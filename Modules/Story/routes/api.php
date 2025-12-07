<?php

use Illuminate\Support\Facades\Route;
use Modules\Story\Http\Controllers\StoryController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('stories', StoryController::class)->names('story');
});
