<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\DashboardController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Route home
Route::get('/home', [FrontController::class,'index'])->name('home');
// Route Owners
Route::get('/form-owner', [OwnerController::class, 'formOwner'])->name('form_owner');
Route::get('/read-owner',[OwnerController::class, 'read'])->name('read_owner');
Route::get('/update-owner',[OwnerController::class, 'update'])->name('update_owner');
Route::get('/delete-owner',[OwnerController::class, 'delete'])->name('delete_owner');
// Route Clients
Route::get('/form-client', [ClientController::class, 'formClient'])->name('form_client');
Route::get('/read-client',[ClientController::class, 'read'])->name('read_client');
Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');

// Route Employees
Route::get('/form-employee', [EmployeeController::class, 'formEmployee'])->name('form_employee');
Route::get('/read-employee',[EmployeeController::class, 'read'])->name('read_employee');
Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
// Route Users
Route::get('/form-user', [UserController::class, 'formUser'])->name('form_user');
Route::get('/read-user',[UserController::class, 'read'])->name('read_user');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
// Route Properties
Route::get('/form-property', [PropertyController::class, 'formProperty'])->name('form_property');
Route::get('/read-property',[PropertyController::class, 'read'])->name('read_property');
Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');

// Route Rents
Route::get('/form-rent', [RentController::class, 'formRent'])->name('form_rent');
Route::get('/read-rent',[RentController::class, 'read'])->name('read_rent');
Route::post('/rents', [RentController::class, 'store'])->name('rents.store');

// Route Sales
Route::get('/form-sale', [SaleController::class, 'formSale'])->name('form_sale');
Route::get('/read-sale',[SaleController::class, 'read'])->name('read_sale');
Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');

// Route Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

