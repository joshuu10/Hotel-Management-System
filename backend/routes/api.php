<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PropertyController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\GuestController;
use App\Http\Controllers\Api\RoomTypeController;
use App\Http\Controllers\Api\RoomController;
use App\Http\Controllers\Api\RatePlanController;
use App\Http\Controllers\Api\TaxFeeController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\HousekeepingController;
use App\Http\Controllers\Api\MaintenanceController;
use App\Http\Controllers\Api\FolioController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PosController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\BrandingController;

Route::prefix('v1')->group(function () {
    // Public routes
    Route::post('/auth/login', [AuthController::class, 'login']);
    
    // Protected routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index']);
        
        // Properties (Super Admin only)
        Route::apiResource('properties', PropertyController::class);
        
        // Users & Roles
        Route::apiResource('users', UserController::class);
        Route::post('/users/{user}/roles', [UserController::class, 'assignRoles']);
        
        // Guests
        Route::apiResource('guests', GuestController::class);
        Route::get('/guests/search/{query}', [GuestController::class, 'search']);
        
        // Room Types
        Route::apiResource('room-types', RoomTypeController::class);
        
        // Rooms
        Route::apiResource('rooms', RoomController::class);
        Route::get('/rooms/availability', [RoomController::class, 'checkAvailability']);
        
        // Rate Plans
        Route::apiResource('rate-plans', RatePlanController::class);
        
        // Taxes & Fees
        Route::apiResource('tax-fees', TaxFeeController::class);
        
        // Reservations
        Route::apiResource('reservations', ReservationController::class);
        Route::post('/reservations/{reservation}/check-in', [ReservationController::class, 'checkIn']);
        Route::post('/reservations/{reservation}/check-out', [ReservationController::class, 'checkOut']);
        Route::post('/reservations/{reservation}/cancel', [ReservationController::class, 'cancel']);
        
        // Housekeeping
        Route::get('/housekeeping/tasks', [HousekeepingController::class, 'index']);
        Route::post('/housekeeping/tasks', [HousekeepingController::class, 'store']);
        Route::put('/housekeeping/tasks/{task}', [HousekeepingController::class, 'update']);
        Route::get('/housekeeping/board', [HousekeepingController::class, 'board']);
        
        // Maintenance
        Route::apiResource('maintenance-tickets', MaintenanceController::class);
        Route::post('/maintenance-tickets/{ticket}/assign', [MaintenanceController::class, 'assign']);
        Route::post('/maintenance-tickets/{ticket}/complete', [MaintenanceController::class, 'complete']);
        
        // Folios
        Route::get('/folios/{reservation}', [FolioController::class, 'show']);
        Route::post('/folios/{reservation}/items', [FolioController::class, 'addItem']);
        Route::delete('/folios/items/{item}', [FolioController::class, 'removeItem']);
        
        // Payments
        Route::post('/payments', [PaymentController::class, 'store']);
        Route::post('/refunds', [PaymentController::class, 'refund']);
        
        // POS
        Route::apiResource('pos/items', PosController::class);
        Route::post('/pos/orders', [PosController::class, 'createOrder']);
        
        // Reports
        Route::get('/reports/occupancy', [ReportController::class, 'occupancy']);
        Route::get('/reports/revenue', [ReportController::class, 'revenue']);
        Route::get('/reports/payments', [ReportController::class, 'payments']);
        Route::get('/reports/no-shows', [ReportController::class, 'noShows']);
        Route::get('/reports/guest-ledger', [ReportController::class, 'guestLedger']);
        Route::get('/reports/export/{type}', [ReportController::class, 'export']);
        
        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);
        
        // Branding
        Route::post('/branding/logo', [BrandingController::class, 'uploadLogo']);
        Route::get('/branding/logo', [BrandingController::class, 'getLogo']);
    });
});
