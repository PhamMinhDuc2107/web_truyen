<?php

namespace Modules\Admin\Services;

use App\Shared\Enums\StateStatusEnum;
use Illuminate\Database\Eloquent\Collection;
use Modules\Admin\Interfaces\AdminRepositoryInterface;

class AdminService
{
    private AdminRepositoryInterface $adminRepository;
    public function __construct(
        AdminRepositoryInterface $adminRepository,
    ) {
        $this->adminRepository = $adminRepository;
    }
    public function getAllAdminActive(): ?Collection
    {
        return $this->adminRepository->findWhere([
            'deleted_at' => null
        ]);
    }
}
