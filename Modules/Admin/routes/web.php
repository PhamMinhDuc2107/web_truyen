<?php

use Illuminate\Support\Facades\Route;
use Modules\Admin\app\Http\Controllers\Admin\AdminController;

Route::resource('admins', AdminController::class)->names('admin');
