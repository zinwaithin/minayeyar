<?php

use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

// MIN AYEYAR - Protected Admin Menu Routes

Route::middleware([EnsureAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Menu List
        Route::get('/menu-items', [
            MenuItemController::class,
            'index'
        ])->name('menu-items.index');

        // Create Form
        Route::get('/menu-items/create', [
            MenuItemController::class,
            'create'
        ])->name('menu-items.create');

        // Store New Menu Item
        Route::post('/menu-items', [
            MenuItemController::class,
            'store'
        ])->name('menu-items.store');

        // Edit Form
        Route::get('/menu-items/{menuItem}/edit', [
            MenuItemController::class,
            'edit'
        ])->name('menu-items.edit');

        // Update Menu Item
        Route::put('/menu-items/{menuItem}', [
            MenuItemController::class,
            'update'
        ])->name('menu-items.update');

        // Delete Menu Item
        Route::delete('/menu-items/{menuItem}', [
            MenuItemController::class,
            'destroy'
        ])->name('menu-items.destroy');

    });
