<?php

namespace Modules\Admin\Services;

use Modules\Admin\Repositories\Interfaces\AdminRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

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
        return $this->adminRepository->getAdminActive();
    }
}
