<?php
namespace Modules\Admin\UseCases\Admin;

use Modules\Admin\Services\AdminService;

class IndexUseCase
{
    public function __construct(
        private readonly AdminService $service,
    ) {}
    public function execute(): array
    {
        return $this->service->getAllAdminActive()?->toArray();
    }
}
