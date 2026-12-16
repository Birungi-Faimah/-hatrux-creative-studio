<?php
declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\PageController;
use App\Controllers\BookingController;
use App\Controllers\Admin\AuthController as AdminAuthController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;

return [
    'GET' => [
        '/'                 => [HomeController::class, 'index'],
        '/services'         => [PageController::class, 'services'],
        '/gallery'          => [PageController::class, 'gallery'],
        '/packages'         => [PageController::class, 'packages'],
        '/about'            => [PageController::class, 'about'],
        '/contact'          => [PageController::class, 'contact'],
        '/book'             => [BookingController::class, 'index'],
        '/admin/login'      => [AdminAuthController::class, 'showLogin'],
        '/admin'            => [AdminDashboardController::class, 'index'],
        '/admin/bookings'   => [AdminDashboardController::class, 'bookings'],
        '/admin/messages'   => [AdminDashboardController::class, 'messages'],
        '/admin/packages'   => [AdminDashboardController::class, 'packages'],
    ],

    'POST' => [
        '/contact'          => [PageController::class, 'submitContact'],
        '/book'             => [BookingController::class, 'store'],
        '/newsletter'       => [PageController::class, 'subscribe'],
        '/admin/login'      => [AdminAuthController::class, 'login'],
        '/admin/logout'     => [AdminAuthController::class, 'logout'],
        '/admin/bookings/{id}/status' => [AdminDashboardController::class, 'updateBooking'],
    ],
];
