<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\LeaveController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\ReportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('profile', [AuthController::class, 'getProfile']);
        Route::put('profile', [AuthController::class, 'updateProfile']);
        Route::post('change-password', [AuthController::class, 'changePassword']);
    });

    // Attendance routes
    Route::prefix('attendance')->group(function () {
        Route::post('check-in', [AttendanceController::class, 'checkIn']);
        Route::post('check-out', [AttendanceController::class, 'checkOut']);
        Route::get('today', [AttendanceController::class, 'getToday']);
        Route::get('history', [AttendanceController::class, 'getHistory']);
        Route::get('statistics', [AttendanceController::class, 'getStatistics']);
        Route::get('monthly/{year}/{month}', [AttendanceController::class, 'getMonthly']);
    });

    // Leave routes
    Route::prefix('leaves')->group(function () {
        Route::get('/', [LeaveController::class, 'index']);
        Route::get('balance', [LeaveController::class, 'getBalance']);
        Route::get('pending', [LeaveController::class, 'getPending']);
        Route::get('{id}', [LeaveController::class, 'show']);
        Route::post('/', [LeaveController::class, 'store']);
        Route::put('{id}', [LeaveController::class, 'update']);
        Route::delete('{id}', [LeaveController::class, 'destroy']);
        Route::post('{id}/approve', [LeaveController::class, 'approve']);
        Route::post('{id}/reject', [LeaveController::class, 'reject']);
        Route::post('{id}/cancel', [LeaveController::class, 'cancel']);
    });

    // Employee routes (Admin/HR only)
    Route::middleware(['role:admin,hr'])->prefix('employees')->group(function () {
        Route::get('/', [EmployeeController::class, 'index']);
        Route::get('{id}', [EmployeeController::class, 'show']);
        Route::post('/', [EmployeeController::class, 'store']);
        Route::put('{id}', [EmployeeController::class, 'update']);
        Route::delete('{id}', [EmployeeController::class, 'destroy']);
        Route::get('{id}/attendance', [EmployeeController::class, 'getAttendance']);
        Route::get('{id}/leaves', [EmployeeController::class, 'getLeaves']);
    });

    // Report routes (Admin/HR only)
    Route::middleware(['role:admin,hr'])->prefix('reports')->group(function () {
        Route::get('dashboard', [ReportController::class, 'getDashboard']);
        Route::get('attendance', [ReportController::class, 'getAttendanceReport']);
        Route::get('leave', [ReportController::class, 'getLeaveReport']);
        Route::get('export/attendance', [ReportController::class, 'exportAttendance']);
        Route::get('export/leave', [ReportController::class, 'exportLeave']);
    });

    // Notification routes
    Route::prefix('notifications')->group(function () {
        Route::get('/', function (Request $request) {
            return response()->json([
                'success' => true,
                'data' => $request->user()->notifications()->paginate(20)
            ]);
        });
        Route::post('{id}/read', function ($id) {
            $notification = auth()->user()->notifications()->find($id);
            if ($notification) {
                $notification->markAsRead();
            }
            return response()->json(['success' => true]);
        });
        Route::post('read-all', function () {
            auth()->user()->unreadNotifications->markAsRead();
            return response()->json(['success' => true]);
        });
        Route::get('unread-count', function () {
            return response()->json([
                'success' => true,
                'data' => ['count' => auth()->user()->unreadNotifications()->count()]
            ]);
        });
        Route::post('register-device', function (Request $request) {
            // Handle push notification device token registration
            return response()->json(['success' => true]);
        });
    });
});
