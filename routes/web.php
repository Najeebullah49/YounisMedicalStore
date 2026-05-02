<?php
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Models\Measurement;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route:: get('/',function(){
    return view('signIn');
})->name('login');
Route::get('/home', function () {
    return view('Home');
})->name('home');
Route:: get('/signUp',function(){
    return view('signUp');
})->name('signUp');
Route:: get('/headerFooter',function(){
    return view('headerFooter');
});
Route:: get('/footer',function(){
    return view('pages.footer');
});
Route:: get('/header',function(){
    return view('pages.header');
});
Route:: post('/registerUser',[UserController::class,'registerUser']);
Route:: post('/loginUser',[UserController::class,'loginUser']);
//admin site
Route::get('/displayDashboard', [DashboardController::class, 'showDashboard'])->name('displayDashboard');
Route::get('/customers', [AdminController::class, 'customersDetails']);
//Admin Profile
Route::get('/adminprofile',[AdminController::class, 'adminProfile']);
Route::post('/admin/update-name', [AdminController::class, 'updateName'])->name('admin.updateName');
// Update email
Route::post('/admin/update-email', [AdminController::class, 'updateEmail'])->name('admin.updateEmail');
//Change admin picture
Route::post('/admin/update-photo', [AdminController::class, 'updatePicture'])->name('admin.updatePicture');
//Admin password change
Route::post('/admin/change-password', [AdminController::class, 'changePassword'])->name('admin.changePassword');
// Setting admin manage profile
Route::get('/s_a_manageprofile', [AdminController::class, 'settingupdateProfile'])->name('s_a_manageprofile');

// Profile page
Route::get('/admin_manageprofile', [AdminController::class, 'updateProfile'])->name('admin.manage.profile');
// Admin register
Route::get('admin_register', function(){

    return view('admin.admin_register');
})->name('admin.register');
Route::post('/registeradmin', [AdminController::class, 'AdminRegister'])->name('admin.register');
//Chart
Route::get('/charts', [OrderController::class, 'showCharts'])->name('charts');
Route::get('/profits', [AdminController::class, 'showProfits'])->name('profits');
//view user pendding

Route:: post('/registerAdmin',[UserController::class,'registerAdmin'])->name('register.Admin');
Route:: get('/signUpAdmin',function(){
    return view('admin/admin_register');
})->name('signUpAdmin');
//Admin logout
Route:: get('/adminlogout',[UserController::class,'adminLogout']);
Route::get('/uploadstock', [StockController::class, 'index'])->name('stock.index');
Route::post('/stock', [StockController::class, 'store'])->name('stock.store');
Route::get('/sold', [StockController::class, 'sold'])->name('sold.stock');
Route::get('/invoice', [InvoiceController::class, 'index'])->name('invoice.index');
Route::post('/invoice/sell', [InvoiceController::class, 'sell'])->name('invoice.sell');
Route::get('/invoice/print/{id}', [InvoiceController::class, 'print'])->name('invoice.print');
Route:: get('/template', function(){
    return view('admin/template');          
});
Route::post('/invoice.store', [InvoiceController::class, 'store'])->name('invoice.store');
Route::get('/invoice_list', [InvoiceController::class, 'invoice_list'])->name('admin.invoice_list');
Route::get('/current_stock', [InvoiceController::class, 'current_stock'])->name('current.stock');

// Invoices Filter Routes
Route::get('/invoices/daily', [InvoiceController::class, 'dailyInvoices'])->name('invoices.daily');
Route::get('/invoices/weekly', [InvoiceController::class, 'weeklyInvoices'])->name('invoices.weekly');
Route::get('/invoices/monthly', [InvoiceController::class, 'monthlyInvoices'])->name('invoices.monthly');
Route::get('/invoices/yearly', [InvoiceController::class, 'yearlyInvoices'])->name('invoices.yearly');
Route::get('/print/{id}', [InvoiceController::class, 'print'])->name('admin.print');


    Route::get('/invoices/{id}', [App\Http\Controllers\InvoiceController::class, 'show'])->name('admin.invoices.show');
    Route::get('/invoices/{id}/edit', [App\Http\Controllers\InvoiceController::class, 'edit'])->name('admin.invoices.edit');
    Route::put('/invoices/{id}', [App\Http\Controllers\InvoiceController::class, 'update'])->name('invoice.update');
    Route::delete('/invoices/{id}', [App\Http\Controllers\InvoiceController::class, 'destroy'])->name('admin.invoices.destroy');

Route::get('/stock/{id}', [StockController::class, 'showStock'])->name('stock.show');
Route::get('/stock/{id}/edit', [StockController::class, 'editStock'])->name('stock.edit');
Route::delete('/stock/{id}', [StockController::class, 'destroyStock'])->name('stock.destroy');


Route::put('/stock/{id}', [StockController::class, 'updateStock'])->name('stock.update');
