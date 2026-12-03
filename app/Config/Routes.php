<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ------------------------------------------------------------------
// Public
// ------------------------------------------------------------------
$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// ------------------------------------------------------------------
// Authentication
// ------------------------------------------------------------------
$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('auth/login', 'AuthController::processLogin');
    $routes->get('register', 'AuthController::register');
    $routes->post('auth/register', 'AuthController::processRegister');
    $routes->get('forgot-password', 'AuthController::forgot');
    $routes->post('forgot-password', 'AuthController::processForgot');
    $routes->get('reset-password/(:segment)', 'AuthController::reset/$1');
    $routes->post('reset-password', 'AuthController::processReset');
});
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// ------------------------------------------------------------------
// Customer portal (semua user login dapat memesan tiket)
// ------------------------------------------------------------------
$routes->group('customer', ['filter' => 'role'], static function ($routes) {
    $routes->get('dashboard', 'CustomerController::index');
    $routes->post('checkout', 'BookingController::select');
    $routes->get('checkout', 'BookingController::checkout');
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');
    $routes->get('bookings/(:segment)/pdf', 'BookingController::pdf/$1');
    $routes->post('payments', 'PaymentController::store');
    $routes->get('payments/(:segment)', 'PaymentController::show/$1');
    $routes->post('payments/(:segment)/simulate', 'PaymentController::simulate/$1');
    $routes->get('payments/(:segment)/receipt', 'PaymentController::receipt/$1');
    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::pdf/$1');
    $routes->get('tickets/(:segment)', 'ETicketController::show/$1');
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile', 'ProfileController::update');
    $routes->post('profile/password', 'ProfileController::password');
});

// ------------------------------------------------------------------
// Management portal (Admin, Organizer, Officer)
// ------------------------------------------------------------------
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function ($routes) {
    $all = ['filter' => 'role:admin,organizer,officer'];
    $mgr = ['filter' => 'role:admin,organizer'];
    $adm = ['filter' => 'role:admin'];

    $routes->get('dashboard', 'DashboardController::index', $all);
    $routes->get('profile', '\App\Controllers\ProfileController::index', $all);
    $routes->post('profile', '\App\Controllers\ProfileController::update', $all);
    $routes->post('profile/password', '\App\Controllers\ProfileController::password', $all);

    // Events (PUT/DELETE via form method spoofing _method)
    $routes->get('events', 'EventController::index', $mgr);
    $routes->get('events/new', 'EventController::new', $mgr);
    $routes->post('events', 'EventController::create', $mgr);
    $routes->get('events/(:num)', 'EventController::show/$1', $mgr);
    $routes->get('events/(:num)/edit', 'EventController::edit/$1', $mgr);
    $routes->put('events/(:num)', 'EventController::update/$1', $mgr);
    $routes->delete('events/(:num)', 'EventController::delete/$1', $mgr);
    $routes->post('events/(:num)/status', 'EventController::status/$1', $mgr);
    $routes->post('events/(:num)/restore', 'EventController::restore/$1', $mgr);
    $routes->post('events/(:num)/officers', 'EventController::assignOfficer/$1', $mgr);
    $routes->delete('events/(:num)/officers/(:num)', 'EventController::removeOfficer/$1/$2', $mgr);

    // Ticket categories
    $routes->get('events/(:num)/tickets/new', 'TicketController::new/$1', $mgr);
    $routes->post('events/(:num)/tickets', 'TicketController::create/$1', $mgr);
    $routes->get('tickets/(:num)/edit', 'TicketController::edit/$1', $mgr);
    $routes->put('tickets/(:num)', 'TicketController::update/$1', $mgr);
    $routes->post('tickets/(:num)/toggle', 'TicketController::toggle/$1', $mgr);
    $routes->delete('tickets/(:num)', 'TicketController::delete/$1', $mgr);

    // Bookings & payments
    $routes->get('bookings', 'BookingController::index', $mgr);
    $routes->get('bookings/(:segment)', 'BookingController::show/$1', $mgr);
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1', $mgr);
    $routes->post('bookings/(:segment)/refund', 'BookingController::refund/$1', $adm);
    $routes->get('payments', 'PaymentController::index', $mgr);
    $routes->post('payments/(:num)/verify', 'PaymentController::verify/$1', $mgr);
    $routes->post('payments/(:num)/reject', 'PaymentController::reject/$1', $mgr);
    $routes->get('payment-logs', 'PaymentController::logs', $adm);
    $routes->get('etickets', 'ETicketController::index', $mgr);

    // Check-in / QR validation
    $routes->get('checkin', 'ValidationController::index', $all);
    $routes->get('checkin/(:num)', 'ValidationController::scanner/$1', $all);
    $routes->post('checkin/(:num)/validate', 'ValidationController::validateTicket/$1', $all);
    $routes->get('checkin/(:num)/attendance', 'ValidationController::attendance/$1', $all);

    // Reports
    $routes->get('reports', 'ReportController::index', $mgr);
    $routes->get('reports/export/(pdf|excel)', 'ReportController::export/$1', $mgr);

    // Super Admin only
    $routes->get('users', 'UserController::index', $adm);
    $routes->get('users/new', 'UserController::new', $adm);
    $routes->post('users', 'UserController::create', $adm);
    $routes->get('users/(:num)/edit', 'UserController::edit/$1', $adm);
    $routes->put('users/(:num)', 'UserController::update/$1', $adm);
    $routes->post('users/(:num)/toggle', 'UserController::toggle/$1', $adm);
    $routes->delete('users/(:num)', 'UserController::delete/$1', $adm);
    $routes->get('categories', 'CategoryController::index', $adm);
    $routes->post('categories', 'CategoryController::create', $adm);
    $routes->put('categories/(:num)', 'CategoryController::update/$1', $adm);
    $routes->delete('categories/(:num)', 'CategoryController::delete/$1', $adm);
    $routes->get('activity-logs', 'LogController::index', $adm);
    $routes->get('settings', 'LogController::settings', $adm);
});

// ------------------------------------------------------------------
// Webhook payment gateway (tanpa sesi & CSRF; WAJIB verifikasi signature)
// ------------------------------------------------------------------
$routes->post('webhooks/payment', 'WebhookController::payment');
