<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use App\Requests\StoreUserRequest;

class UserService
{
    private ImageModerationService $moderation;

    public function __construct(
        private UserRepository $userRepository
    ) {
        $this->moderation = new ImageModerationService();
    }

    /**
     * Modera imagem de perfil do usuário, se houver
     */
    private function moderatePhoto(array &$data): void
    {
        if (!empty($data['photo']) && str_starts_with($data['photo'], 'data:')) {
            $result = $this->moderation->moderateBase64($data['photo']);
            if (!$result['approved']) {
                throw new \InvalidArgumentException(json_encode([
                    'errors' => ['photo' => $result['reason']],
                ]));
            }
        }
    }

    /**
     * Cria um novo usuário com dados sanitizados e senha hasheada com Argon2id
     */
    public function create(array $data): User
    {
        $data = sanitize_inputs($data);

        // Modera foto antes de persistir
        $this->moderatePhoto($data);

        // Valida com StoreUserRequest
        $request = new StoreUserRequest();
        $data = $request->validated($data);

        return $this->userRepository->create($data);
    }

    /**
     * Autentica usuário com verificação timing-safe de senha Argon2id
     * Aplica rehash automático se a configuração do Argon2id mudou
     */
    public function authenticate(string $email, string $password): ?User
    {
        $email = sanitize_input($email);
        $user = $this->userRepository->findByEmail($email);

        if ($user === null) {
            return null;
        }

        if (!$user->verifyPassword($password)) {
            return null;
        }

        // Rehash automático: se os parâmetros do Argon2id mudaram, atualiza
        if ($user->passwordNeedsRehash()) {
            $this->userRepository->update($user->id, [
                'password' => $password, // o mutator do model aplica hash
            ]);
        }

        return $user;
    }

    /**
     * Busca usuário por ID com saída escapada
     */
    public function findById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    /**
     * Lista todos os usuários
     */
    public function findAll(): array
    {
        return $this->userRepository->findAll();
    }

    /**
     * Atualiza dados do usuário com sanitização
     */
    public function update(int $id, array $data): ?User
    {
        $data = sanitize_inputs($data);

        // Modera foto antes de persistir
        $this->moderatePhoto($data);

        // Valida com StoreUserRequest ignorando o próprio ID
        $request = new StoreUserRequest($id);
        $data = $request->validated($data);

        return $this->userRepository->update($id, $data);
    }

    /**
     * Remove um usuário
     */
    public function delete(int $id): bool
    {
        return $this->userRepository->delete($id);
    }
}
