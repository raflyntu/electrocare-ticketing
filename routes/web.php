<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\TicketController;

Route::get('/', fn() => redirect()->route('login'));

// Autentikasi Login & Register
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // 1. Rute Portal Customer
    Route::get('/customer', [TicketController::class, 'customerMyTickets'])->name('customer.tickets');
    Route::get('/customer/create', [TicketController::class, 'customerCreate'])->name('customer.create');
    Route::post('/customer/store', [TicketController::class, 'storeTicket'])->name('customer.store');
    Route::get('/customer/track/{ticket_code?}', [TicketController::class, 'customerTrack'])->name('customer.track');
    Route::post('/customer/ticket/{id}/decision', [TicketController::class, 'customerDecision'])->name('customer.decision');
    Route::get('/ticket/{ticket_code}/receipt', [TicketController::class, 'printReceipt'])->name('ticket.receipt');
    Route::get('/ticket/{ticket_code}/receipt/pdf', [ExportController::class, 'downloadReceiptPdf'])->name('ticket.receipt.pdf');

    // Customer Profile
    Route::get('/customer/profile', [AuthController::class, 'showCustomerProfile'])->name('customer.profile');
    Route::put('/customer/profile', [AuthController::class, 'updateCustomerProfile'])->name('customer.profile.update');

    // Export Data (xlsx, xls, csv, pdf)
    Route::get('/export/tickets/{format}', [ExportController::class, 'exportTickets'])->name('export.tickets');
    Route::get('/export/services/{format}', [ExportController::class, 'exportServices'])->name('export.services');
    Route::get('/export/technicians/{format}', [ExportController::class, 'exportTechnicians'])->name('export.technicians');

    // 2. Rute Portal Teknisi
    Route::get('/technician', [TicketController::class, 'technicianQueue'])->name('technician.index');
    Route::get('/technician/ticket/{id}', [TicketController::class, 'technicianShow'])->name('technician.show');
    Route::post('/technician/ticket/{id}/update', [TicketController::class, 'updateByTechnician'])->name('technician.update');

    // 3. Rute Portal Admin (Monitor, Triage, CRUD Teknisi, & CRUD Layanan)
    Route::get('/admin/dashboard', [TicketController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/triage', [TicketController::class, 'adminTriage'])->name('admin.triage');
    Route::post('/admin/ticket/{id}/assign', [TicketController::class, 'assignTicket'])->name('admin.assign');

    // CRUD Karyawan / Teknisi
    Route::get('/admin/technicians', [TicketController::class, 'adminTechnicians'])->name('admin.technicians');
    Route::post('/admin/technicians', [TicketController::class, 'storeTechnician'])->name('admin.technicians.store');
    Route::put('/admin/technicians/{id}', [TicketController::class, 'updateTechnician'])->name('admin.technicians.update');
    Route::delete('/admin/technicians/{id}', [TicketController::class, 'destroyTechnician'])->name('admin.technicians.destroy');

    // CRUD Katalog Layanan Service
    Route::get('/admin/services', [TicketController::class, 'adminServices'])->name('admin.services');
    Route::post('/admin/services', [TicketController::class, 'storeService'])->name('admin.services.store');
    Route::put('/admin/services/{id}', [TicketController::class, 'updateService'])->name('admin.services.update');
    Route::delete('/admin/services/{id}', [TicketController::class, 'destroyService'])->name('admin.services.destroy');
});