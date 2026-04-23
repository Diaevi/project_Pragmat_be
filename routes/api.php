<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\InboxController;
use App\Http\Controllers\Api\CalendarController;
use App\Http\Controllers\Api\TrainingTypesController;
use App\Http\Controllers\Api\EmployeesController;
use App\Http\Controllers\Api\PositionsController;
use App\Http\Controllers\Api\DepartmentsController;
use App\Http\Controllers\Api\BrigadesController;
use App\Http\Controllers\Api\MobilizationController;
use App\Http\Controllers\Api\HeatmapController;
use App\Http\Controllers\Api\MatrixController;

Route::prefix('api')->group(function () {
    // Основные эндпоинты
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/inbox', [InboxController::class, 'index']);
    Route::get('/calendar', [CalendarController::class, 'index']);
    
    // Справочники
    Route::get('/training-types', [TrainingTypesController::class, 'index']);
    Route::get('/employees', [EmployeesController::class, 'index']);
    Route::get('/positions', [PositionsController::class, 'index']);
    Route::get('/departments', [DepartmentsController::class, 'index']);
    
    // Бригады и мобилизация
    Route::get('/brigades', [BrigadesController::class, 'index']);
    Route::get('/mobilization', [MobilizationController::class, 'index']);
    
    // Тепловая карта и матрица
    Route::get('/heatmap', [HeatmapController::class, 'index']);
    Route::get('/matrix', [MatrixController::class, 'index']);
    
    // Детальный просмотр сотрудника
    Route::get('/employees/{id}', [EmployeesController::class, 'show']);
});