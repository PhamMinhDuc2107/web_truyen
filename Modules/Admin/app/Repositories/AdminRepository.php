<?php

namespace Modules\Admin\Repositories;

use App\Shared\Repositories\BaseRepository;
use Modules\Admin\Interfaces\AdminRepositoryInterface;
use Modules\Admin\Models\AdminModel;

class AdminRepository extends BaseRepository implements AdminRepositoryInterface
{
    public function getModel(): string
    {
        return AdminModel::class;
    }
}
