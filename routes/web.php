<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Artisan;

// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canRegister' => Features::enabled(Features::registration()),
//     ]);
// })->name('home');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/homily', [HomeController::class, 'homiliesArchive'])->name('homilies.archive');
Route::get('/homily/{id}', [HomeController::class, 'homily'])->name('homily');
Route::get('/merchandise', [HomeController::class, 'merchStore'])->name('merch.store');
Route::get('/merch/{id}', [HomeController::class, 'merchDetail'])->name('merch.detail');
Route::post('/contact', [HomeController::class, 'sendContactEmail'])->name('contact.send');
Route::get('/appointment', [HomeController::class, 'showAppointmentForm'])->name('appointment.form');
Route::post('/appointment/book', [HomeController::class, 'bookAppointment'])->name('appointment.book');

// Route::get('dashboard', function () {
//     return Inertia::render('Dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        //leadership routes
        Route::get('/leadership/add', [DashboardController::class, 'addLeadership'])->name('dashboard.addLeadership');
        Route::get('/leadership', [DashboardController::class, 'leadership'])->name('dashboard.leadership');
        Route::post('/leadership/store', [DashboardController::class, 'storeLeadership'])->name('dashboard.storeLeadership');
        Route::delete('/leadership/delete/{id}', [DashboardController::class, 'deleteLeadership'])->name('dashboard.deleteLeadership');
        Route::get('/leadership/edit/{id}', [DashboardController::class, 'editLeadership'])->name('dashboard.editLeadership');
        Route::post('/leadership/update/{id}', [DashboardController::class, 'updateLeadership'])->name('dashboard.updateLeadership');

        //about routes
        Route::get('/about', [DashboardController::class, 'aboutSection'])->name('dashboard.about');
        
        //homily routes
        Route::get('/homilies', [DashboardController::class, 'homilies'])->name('dashboard.homilies');
        Route::get('/homilies/add', [DashboardController::class, 'addHomily'])->name('dashboard.addHomily');
        Route::post('/homilies/store', [DashboardController::class, 'storeHomily'])->name('dashboard.storeHomily');
        Route::delete('/homilies/delete/{id}', [DashboardController::class, 'deleteHomily'])->name('dashboard.deleteHomily');
        Route::get('/homilies/edit/{id}', [DashboardController::class, 'editHomily'])->name('dashboard.editHomily');
        Route::post('/homilies/update/{id}', [DashboardController::class, 'updateHomily'])->name('dashboard.updateHomily');
        
        //event routes
        Route::get('/events', [DashboardController::class, 'events'])->name('dashboard.events');
        Route::get('/events/add', [DashboardController::class, 'addEvent'])->name('dashboard.addEvent');
        Route::post('/events/store', [DashboardController::class, 'storeEvent'])->name('dashboard.storeEvent');
        Route::delete('/events/delete/{id}', [DashboardController::class, 'deleteEvent'])->name('dashboard.deleteEvent');
        Route::get('/events/edit/{id}', [DashboardController::class, 'editEvent'])->name('dashboard.editEvent');
        Route::post('/events/update/{id}', [DashboardController::class, 'updateEvent'])->name('dashboard.updateEvent');
        
        //merch routes
        Route::get('/merch', [DashboardController::class, 'merch'])->name('dashboard.merch');
        Route::get('/merch/add', [DashboardController::class, 'addMerch'])->name('dashboard.addMerch');
        Route::post('/merch/store', [DashboardController::class, 'storeMerch'])->name('dashboard.storeMerch');
        Route::delete('/merch/delete/{id}', [DashboardController::class, 'deleteMerch'])->name('dashboard.deleteMerch');
        Route::get('/merch/edit/{id}', [DashboardController::class, 'editMerch'])->name('dashboard.editMerch');
        Route::post('/merch/update/{id}', [DashboardController::class, 'updateMerch'])->name('dashboard.updateMerch');
        Route::get('/events/edit/{id}', [DashboardController::class, 'editEvent'])->name('dashboard.editEvent');
        Route::post('/events/update/{id}', [DashboardController::class, 'updateEvent'])->name('dashboard.updateEvent');
        Route::post('/events/list-subscribe', [HomeController::class, 'addEventMail'])->name('dashboard.listEventSubscribe');
        
        //appointment routes
        Route::get('/appointments', [DashboardController::class, 'appointments'])->name('dashboard.appointments');
        Route::delete('/appointments/delete/{id}', [DashboardController::class, 'deleteAppointment'])->name('dashboard.deleteAppointment');
        Route::get('/appointment-settings', [DashboardController::class, 'appointmentSettings'])->name('dashboard.appointmentSettings');
        Route::post('/appointment-settings/store', [DashboardController::class, 'storeAppointmentSettings'])->name('dashboard.storeAppointmentSettings');
        Route::delete('/appointment-settings/delete/{id}', [DashboardController::class, 'deleteAppointmentSettings'])->name('dashboard.deleteAppointmentSettings');
        
        //users routes
        Route::get('/users', [DashboardController::class, 'users'])->name('dashboard.users');
        Route::get('/users/add', [DashboardController::class, 'addUser'])->name('dashboard.addUser');
        Route::post('/users/store', [DashboardController::class, 'storeUser'])->name('dashboard.storeUser');
        Route::delete('/users/delete/{id}', [DashboardController::class, 'deleteUser'])->name('dashboard.deleteUser');
        
        //image upload for CKEditor
        Route::post('/upload-image', [DashboardController::class, 'uploadImage'])->name('dashboard.uploadImage');
    });

    // Route::get('/register', function () {
    //     return view('auth.register');
    // });
});

 Route::get('/optimize', function () {
        Artisan::call('optimize');
        dd('success');
    });

require __DIR__.'/settings.php';
