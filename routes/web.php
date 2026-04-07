<?php

use App\Http\Controllers\InventoryItemController;

Route::get('/', [InventoryItemController::class, 'index']);
