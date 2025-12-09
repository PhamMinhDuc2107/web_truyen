<?php

namespace Modules\Admin\Repositories;

use Illuminate\Database\Eloquent\Collection;
use Modules\Admin\Models\AdminModel;
use Modules\Admin\Repositories\Interfaces\AdminRepositoryInterface;
use Shared\Enums\StateStatusEnum;
use Shared\Repositories\BaseRepository;

class AdminRepository extends BaseRepository implements AdminRepositoryInterface
{
    public function getModel(): string
    {
        return AdminModel::class;
    }
    public function getAdminActive(): ?Collection
    {
        return $this->findWhere([
            'status' => StateStatusEnum::Enable->value
        ]);
    }
}
