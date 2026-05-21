<?php

namespace App\Services;

use App\Models\Vehicle;
use App\Repositories\VehicleRepository;
use App\Requests\StoreVehicleRequest;

/**
 * Service de Vehicle - Regras de negócio para veículos
 * Segue ISO 27001: sanitização de entrada e validação
 * Valida unicidade de placa, chassi e renavam
 * Modera imagens enviadas (base64) com Google Cloud Vision
 */
class VehicleService
{
    private ImageModerationService $moderation;

    public function __construct(
        private VehicleRepository $vehicleRepository
    ) {
        $this->moderation = new ImageModerationService();
    }

    /**
     * Lista veículos com filtros opcionais
     */
    public function list(array $filters = []): \Illuminate\Database\Eloquent\Collection
    {
        return $this->vehicleRepository->findAll($filters);
    }

    /**
     * Busca veículo por ID
     */
    public function find(int $id): ?Vehicle
    {
        return $this->vehicleRepository->findById($id);
    }

    /**
     * Modera imagens base64 nos dados, se houver
     * 
     * @throws \InvalidArgumentException Se alguma imagem for rejeitada
     */
    private function moderateImages(array &$data): void
    {
        // Modera fotos da galeria (photo1..photo6)
        for ($i = 1; $i <= 6; $i++) {
            $field = "photo{$i}";
            if (!empty($data[$field]) && str_starts_with($data[$field], 'data:')) {
                $result = $this->moderation->moderateBase64($data[$field]);
                if (!$result['approved']) {
                    throw new \InvalidArgumentException(json_encode([
                        'errors' => [$field => $result['reason']],
                    ]));
                }
            }
        }

        // Modera foto ANTT
        if (!empty($data['antt_photo']) && str_starts_with($data['antt_photo'], 'data:')) {
            $result = $this->moderation->moderateBase64($data['antt_photo']);
            if (!$result['approved']) {
                throw new \InvalidArgumentException(json_encode([
                    'errors' => ['antt_photo' => $result['reason']],
                ]));
            }
        }
    }

    /**
     * Cria um novo veículo com dados sanitizados e valida unicidade
     */
    public function create(array $data): Vehicle
    {
        $data = sanitize_inputs($data);

        // Modera imagens antes de persistir
        $this->moderateImages($data);

        // Valida com StoreVehicleRequest (inclui unicidade de placa, chassi, renavam)
        $request = new StoreVehicleRequest();
        $data = $request->validated($data);

        return $this->vehicleRepository->create($data);
    }

    /**
     * Atualiza dados do veículo com sanitização e valida unicidade
     */
    public function update(Vehicle $vehicle, array $data): Vehicle
    {
        $data = sanitize_inputs($data);

        // Modera imagens antes de persistir
        $this->moderateImages($data);

        // Valida com StoreVehicleRequest ignorando o próprio ID
        $request = new StoreVehicleRequest($vehicle->id);
        $data = $request->validated($data);

        return $this->vehicleRepository->update($vehicle->id, $data);
    }

    /**
     * Remove um veículo
     */
    public function delete(Vehicle $vehicle): bool
    {
        return $this->vehicleRepository->delete($vehicle->id);
    }
}
