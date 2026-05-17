<?php

use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

// ─── Guest Routes (no login required) ────────────────────────────────────────

Route::get('/', [CatalogController::class, 'index']);
