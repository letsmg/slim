<?php

namespace App\Services;

use App\Models\ScheduledMaintenance;
use App\Repositories\ScheduledMaintenanceRepository;
use App\Requests\StoreScheduledMaintenanceRequest;

/**
 * Service de ScheduledMaintenance - Regras de negócio para manutenções programadas
 * Modera imagens enviadas (base64) com Google Cloud Vision
 */
class ScheduledMaintenanceService
{
    private ImageModerationService $moderation;

    public function __construct(
        private ScheduledMaintenanceRepository $scheduledMaintenanceRepository
    ) {
        $this->moderation = new ImageModerationService();
    }

    public function list(array $filters = []): \Illuminate\Database\Eloquent\Collection
    {
        return $this->scheduledMaintenanceRepository->findAll($filters);
    }

    public function find(int $id): ?ScheduledMaintenance
    {
        return $this->scheduledMaintenanceRepository->findById($id);
    }

    /**
     * Modera imagens base64 nos dados, se houver
     */
    private function moderateImages(array &$data): void
    {
        for ($i = 1; $i <= 3; $i++) {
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
    }

    public function create(array $data): ScheduledMaintenance
    {
        $data = sanitize_inputs($data);

        // Modera imagens antes de persistir
        $this->moderateImages($data);

        // Valida com StoreScheduledMaintenanceRequest
        $request = new StoreScheduledMaintenanceRequest();
        $data = $request->validated($data);

        return $this->scheduledMaintenanceRepository->create($data);
    }

    public function update(ScheduledMaintenance $maintenance, array $data): ScheduledMaintenance
    {
        $data = sanitize_inputs($data);

        // Modera imagens antes de persistir
        $this->moderateImages($data);

        // Valida com StoreScheduledMaintenanceRequest
        $request = new StoreScheduledMaintenanceRequest();
        $data = $request->validated($data);

        return $this->scheduledMaintenanceRepository->update($maintenance->id, $data);
    }

    public function delete(ScheduledMaintenance $maintenance): bool
    {
        return $this->scheduledMaintenanceRepository->delete($maintenance->id);
    }
}
