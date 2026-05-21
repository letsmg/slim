<?php

namespace App\Services;

use App\Logging\Logger;

/**
 * Serviço de Moderação de Imagens - Filtro de conteúdo adulto/NSFW
 * 
 * Implementa verificação de imagens usando:
 * 1. Google Cloud Vision API (SafeSearch) para detecção de conteúdo adulto
 * 2. Verificação de metadados EXIF
 * 3. Análise de dimensões e tamanho
 * 4. Bloqueio de extensões não permitidas
 * 
 * Segue ISO 27001: validação de uploads e prevenção de conteúdo malicioso
 * 
 * Para usar a API do Google Cloud Vision:
 * 1. Crie uma conta no Google Cloud Console
 * 2. Ative a Vision API
 * 3. Crie uma chave de API (API Key)
 * 4. Adicione GOOGLE_VISION_API_KEY=suachave no .env
 */
class ImageModerationService
{
    /** Extensões permitidas */
    private array $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    /** Tamanho máximo em bytes (10MB) */
    private int $maxFileSize = 10485760;

    /** Dimensões máximas (px) */
    private int $maxWidth = 4096;
    private int $maxHeight = 4096;

    /** Google Cloud Vision API Key */
    private ?string $visionApiKey = null;

    /** Limiar de confiança para considerar conteúdo adulto (0.0 a 1.0) */
    private float $adultThreshold = 0.7;
    private float $violenceThreshold = 0.8;

    public function __construct()
    {
        $this->visionApiKey = $_ENV['GOOGLE_VISION_API_KEY'] ?? null;
    }

    /**
     * Verifica se uma imagem (arquivo upload) é segura
     * 
     * @param array $file Arquivo do $_FILES
     * @return array{approved: bool, reason: string|null}
     */
    public function moderate(array $file): array
    {
        // Verifica se houve erro no upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            Logger::channel('moderation')->warning('Erro no upload de imagem', [
                'error_code' => $file['error'],
            ]);
            return ['approved' => false, 'reason' => 'Erro no upload do arquivo.'];
        }

        // Verifica extensão
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $this->allowedExtensions)) {
            Logger::channel('moderation')->warning('Extensao nao permitida', [
                'extension' => $extension,
                'filename' => $file['name'],
            ]);
            return ['approved' => false, 'reason' => 'Extensão de arquivo não permitida. Use: ' . implode(', ', $this->allowedExtensions)];
        }

        // Verifica tamanho
        if ($file['size'] > $this->maxFileSize) {
            Logger::channel('moderation')->warning('Arquivo muito grande', [
                'size' => $file['size'],
                'max' => $this->maxFileSize,
            ]);
            return ['approved' => false, 'reason' => 'Arquivo muito grande. Máximo: 10MB.'];
        }

        // Verifica MIME type real (não confiar apenas na extensão)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
        ];

        if (!in_array($mimeType, $allowedMimes)) {
            Logger::channel('moderation')->warning('MIME type invalido', [
                'mime' => $mimeType,
                'filename' => $file['name'],
            ]);
            return ['approved' => false, 'reason' => 'Tipo de arquivo inválido.'];
        }

        // Verifica dimensões
        $imageInfo = getimagesize($file['tmp_name']);
        if ($imageInfo !== false) {
            $width = $imageInfo[0];
            $height = $imageInfo[1];

            if ($width > $this->maxWidth || $height > $this->maxHeight) {
                Logger::channel('moderation')->warning('Dimensoes excedidas', [
                    'width' => $width,
                    'height' => $height,
                    'max_width' => $this->maxWidth,
                    'max_height' => $this->maxHeight,
                ]);
                return ['approved' => false, 'reason' => "Dimensões máximas: {$this->maxWidth}x{$this->maxHeight}px."];
            }
        }

        // Verifica metadados EXIF para conteúdo suspeito
        if ($mimeType === 'image/jpeg' && function_exists('exif_read_data')) {
            try {
                $exif = @exif_read_data($file['tmp_name'], 'EXIF', true);
                if ($exif !== false) {
                    if (!empty($exif['IFD0']['Software'])) {
                        Logger::channel('moderation')->info('Imagem editada detectada', [
                            'software' => $exif['IFD0']['Software'],
                            'filename' => $file['name'],
                        ]);
                    }
                }
            } catch (\Exception $e) {
                // Ignora erros de EXIF
            }
        }

        // Verificação com Google Cloud Vision API (SafeSearch)
        if ($this->visionApiKey) {
            $visionResult = $this->checkWithGoogleVision($file['tmp_name']);
            if (!$visionResult['approved']) {
                Logger::channel('moderation')->warning('Imagem rejeitada pelo Google Vision', [
                    'reason' => $visionResult['reason'],
                    'filename' => $file['name'],
                ]);
                return $visionResult;
            }
        } else {
            Logger::channel('moderation')->info('Google Vision API nao configurada. Pulando verificacao de conteudo.', [
                'filename' => $file['name'],
            ]);
        }

        Logger::channel('moderation')->info('Imagem aprovada', [
            'filename' => $file['name'],
            'size' => $file['size'],
            'mime' => $mimeType,
        ]);

        return ['approved' => true, 'reason' => null];
    }

    /**
     * Verifica imagem usando Google Cloud Vision API (SafeSearch)
     * 
     * @param string $imagePath Caminho temporário da imagem
     * @return array{approved: bool, reason: string|null}
     */
    private function checkWithGoogleVision(string $imagePath): array
    {
        if (!$this->visionApiKey) {
            return ['approved' => true, 'reason' => null];
        }

        try {
            // Lê a imagem e codifica em base64
            $imageData = base64_encode(file_get_contents($imagePath));
            if ($imageData === false || $imageData === '') {
                return ['approved' => false, 'reason' => 'Erro ao ler a imagem para verificação.'];
            }

            // Monta requisição para Google Cloud Vision API
            $requestBody = json_encode([
                'requests' => [
                    [
                        'image' => [
                            'content' => $imageData,
                        ],
                        'features' => [
                            [
                                'type' => 'SAFE_SEARCH_DETECTION',
                                'maxResults' => 1,
                            ],
                        ],
                    ],
                ],
            ]);

            $url = 'https://vision.googleapis.com/v1/images:annotate?key=' . urlencode($this->visionApiKey);

            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $url,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $requestBody,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($requestBody),
                ],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_SSL_VERIFYPEER => true,
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($curlError) {
                Logger::channel('moderation')->error('Erro na requisicao ao Google Vision', [
                    'error' => $curlError,
                ]);
                // Em caso de erro de rede, permite o upload (fail open)
                return ['approved' => true, 'reason' => null];
            }

            if ($httpCode !== 200) {
                Logger::channel('moderation')->error('Google Vision retornou erro', [
                    'http_code' => $httpCode,
                    'response' => substr($response, 0, 500),
                ]);
                // Em caso de erro da API, permite o upload (fail open)
                return ['approved' => true, 'reason' => null];
            }

            $result = json_decode($response, true);
            $safeSearch = $result['responses'][0]['safeSearchAnnotation'] ?? null;

            if (!$safeSearch) {
                return ['approved' => true, 'reason' => null];
            }

            // Mapeia likelihood para valor numérico
            $likelihoodMap = [
                'UNKNOWN' => 0,
                'VERY_UNLIKELY' => 0.1,
                'UNLIKELY' => 0.3,
                'POSSIBLE' => 0.5,
                'LIKELY' => 0.7,
                'VERY_LIKELY' => 0.9,
            ];

            $adultScore = $likelihoodMap[$safeSearch['adult'] ?? 'UNKNOWN'] ?? 0;
            $violenceScore = $likelihoodMap[$safeSearch['violence'] ?? 'UNKNOWN'] ?? 0;
            $racyScore = $likelihoodMap[$safeSearch['racy'] ?? 'UNKNOWN'] ?? 0;
            $medicalScore = $likelihoodMap[$safeSearch['medical'] ?? 'UNKNOWN'] ?? 0;
            $spoofScore = $likelihoodMap[$safeSearch['spoof'] ?? 'UNKNOWN'] ?? 0;

            Logger::channel('moderation')->info('Google Vision SafeSearch result', [
                'adult' => $safeSearch['adult'] ?? 'UNKNOWN',
                'violence' => $safeSearch['violence'] ?? 'UNKNOWN',
                'racy' => $safeSearch['racy'] ?? 'UNKNOWN',
                'medical' => $safeSearch['medical'] ?? 'UNKNOWN',
                'spoof' => $safeSearch['spoof'] ?? 'UNKNOWN',
            ]);

            // Verifica se o conteúdo é inapropriado
            if ($adultScore >= $this->adultThreshold) {
                return ['approved' => false, 'reason' => 'Imagem rejeitada: conteúdo adulto detectado.'];
            }

            if ($violenceScore >= $this->violenceThreshold) {
                return ['approved' => false, 'reason' => 'Imagem rejeitada: conteúdo violento detectado.'];
            }

            // Racy (sugestivo) com threshold mais alto
            if ($racyScore >= 0.9) {
                return ['approved' => false, 'reason' => 'Imagem rejeitada: conteúdo sugestivo detectado.'];
            }

            return ['approved' => true, 'reason' => null];

        } catch (\Exception $e) {
            Logger::channel('moderation')->error('Excecao no Google Vision', [
                'error' => $e->getMessage(),
            ]);
            // Em caso de exceção, permite o upload (fail open)
            return ['approved' => true, 'reason' => null];
        }
    }

    /**
     * Verifica se uma imagem em base64 é segura
     * Usado quando as imagens são enviadas como string base64 no JSON
     * 
     * @param string $base64String String base64 da imagem (com ou sem prefixo data:image)
     * @return array{approved: bool, reason: string|null}
     */
    public function moderateBase64(string $base64String): array
    {
        // Remove prefixo data:image/...;base64, se existir
        if (str_contains($base64String, 'base64,')) {
            $base64String = substr($base64String, strpos($base64String, 'base64,') + 7);
        }

        // Decodifica base64
        $imageData = base64_decode($base64String, true);
        if ($imageData === false || $imageData === '') {
            return ['approved' => false, 'reason' => 'Dados de imagem inválidos.'];
        }

        // Verifica tamanho (10MB)
        if (strlen($imageData) > $this->maxFileSize) {
            return ['approved' => false, 'reason' => 'Imagem muito grande. Máximo: 10MB.'];
        }

        // Salva em arquivo temporário para análise
        $tmpFile = tempnam(sys_get_temp_dir(), 'img_mod_');
        if ($tmpFile === false) {
            return ['approved' => true, 'reason' => null]; // fail open
        }
        file_put_contents($tmpFile, $imageData);

        try {
            // Verifica dimensões
            $imageInfo = @getimagesize($tmpFile);
            if ($imageInfo !== false) {
                $width = $imageInfo[0];
                $height = $imageInfo[1];
                if ($width > $this->maxWidth || $height > $this->maxHeight) {
                    unlink($tmpFile);
                    return ['approved' => false, 'reason' => "Dimensões máximas: {$this->maxWidth}x{$this->maxHeight}px."];
                }
            }

            // Verificação com Google Cloud Vision API
            if ($this->visionApiKey) {
                $visionResult = $this->checkWithGoogleVision($tmpFile);
                if (!$visionResult['approved']) {
                    unlink($tmpFile);
                    return $visionResult;
                }
            }
        } finally {
            if (file_exists($tmpFile)) {
                unlink($tmpFile);
            }
        }

        return ['approved' => true, 'reason' => null];
    }

    /**
     * Move o arquivo de upload para o diretório de destino
     * 
     * @param array $file Arquivo do $_FILES
     * @param string $destination Caminho completo de destino
     * @return bool
     */
    public function moveUpload(array $file, string $destination): bool
    {
        $dir = dirname($destination);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        return move_uploaded_file($file['tmp_name'], $destination);
    }

    /**
     * Gera um nome único para o arquivo
     * 
     * @param string $extension Extensão do arquivo
     * @return string Nome único
     */
    public function generateUniqueFilename(string $extension): string
    {
        return bin2hex(random_bytes(16)) . '.' . $extension;
    }
}
