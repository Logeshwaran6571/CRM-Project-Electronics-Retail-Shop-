<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');
$routes->post('login/auth', 'AuthController::auth');
$routes->get('logout', 'AuthController::logout');
$routes->get('verify/(:any)', 'VerifyController::index/$1');

$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('search', 'SearchController::index');
    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile/update', 'ProfileController::update');
    
    // API Endpoints
    $routes->get('api/notifications', 'ApiController::notifications');
    
    // Leads
    $routes->get('leads', 'LeadController::index');
    $routes->get('leads/create', 'LeadController::create');
    $routes->post('leads/store', 'LeadController::store');
    $routes->get('leads/edit/(:num)', 'LeadController::edit/$1');
    $routes->post('leads/update/(:num)', 'LeadController::update/$1');
    $routes->get('leads/delete/(:num)', 'LeadController::delete/$1');
    $routes->post('leads/quick-store', 'LeadController::quickStore');
    
    // Follow-ups
    $routes->get('followups', 'FollowUpController::index');
    $routes->post('followups/store', 'FollowUpController::store');
    $routes->get('followups/complete/(:num)', 'FollowUpController::complete/$1');
    $routes->get('followups/delete/(:num)', 'FollowUpController::delete/$1');
    $routes->post('followups/update/(:num)', 'FollowUpController::update/$1');
    $routes->get('followups/deleteAll/(:num)', 'FollowUpController::deleteAll/$1');
    
    // Sales
    $routes->get('sales', 'SalesController::index');
    $routes->get('sales/create', 'SalesController::create');
    $routes->post('sales/store', 'SalesController::store');
    $routes->get('sales/invoice/(:num)', 'SalesController::viewInvoice/$1');
    $routes->get('sales/delete/(:num)', 'SalesController::delete/$1');
    
    // Inventory
    $routes->get('inventory', 'InventoryController::index');
    $routes->post('inventory/product/store', 'InventoryController::storeProduct');
    $routes->post('inventory/product/update/(:num)', 'InventoryController::updateProduct/$1');
    $routes->post('inventory/material/store', 'InventoryController::storeMaterial');
    $routes->post('inventory/material/update/(:num)', 'InventoryController::updateMaterial/$1');

    // Credits
    $routes->get('credits', 'CreditController::index');
    $routes->get('credits/settle/(:num)', 'CreditController::settle/$1');
    $routes->post('credits/pay/(:num)', 'CreditController::pay/$1');
    $routes->get('credits/delete/(:num)', 'CreditController::delete/$1');

    // Admin Only Modules
    $routes->get('staff', 'StaffController::index');
    $routes->post('staff/store', 'StaffController::store');
    $routes->get('staff/delete/(:num)', 'StaffController::delete/$1');
    $routes->get('staff/download-template', 'StaffController::downloadTemplate');
    $routes->post('staff/import', 'StaffController::import');
    $routes->get('reports', 'ReportsController::index');
    $routes->get('reports/analytics', 'ReportsController::analytics');
    $routes->get('settings', 'SettingsController::index');
    $routes->post('settings/update', 'SettingsController::update');
});
