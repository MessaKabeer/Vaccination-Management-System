<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// --- CONTACT FORM SUBMIT ROUTE ---
Route::post('/contact', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'message' => 'required|string',
    ]);

    \App\Models\ContactMessage::create([
        'name' => $request->name,
        'email' => $request->email,
        'message' => $request->message,
    ]);

    // Yahan change kiya hai: Redirect to #contact section
    return redirect()->to(url()->previous() . '#contact')->with('success', 'Thank you! Your message has been sent successfully.');
})->name('contact.store');
// ------------------------

// --- DASHBOARD REDIRECT LOGIC ---
Route::get('/dashboard', function () {
    $user = auth()->user();
    $role = $user?->role ?? 'parent';

    if ($role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($role === 'hospital') {
        return redirect()->route('hospital.dashboard');
    } else {
        return redirect()->route('parent.dashboard');
    }
})->middleware(['auth'])->name('dashboard');

// --- ADMIN ROUTES ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Contact Messages
    Route::get('/messages', [App\Http\Controllers\AdminController::class, 'contactMessages'])->name('admin.messages');
    
    // Hospitals Management
    Route::get('/hospitals', [App\Http\Controllers\AdminController::class, 'hospitals'])->name('admin.hospitals');
    Route::post('/hospitals', [App\Http\Controllers\AdminController::class, 'storeHospital'])->name('admin.hospitals.store');
    Route::get('/hospitals/edit/{id}', [App\Http\Controllers\AdminController::class, 'editHospital'])->name('admin.hospitals.edit');
    Route::post('/hospitals/update/{id}', [App\Http\Controllers\AdminController::class, 'updateHospital'])->name('admin.hospitals.update');
    Route::post('/hospitals/delete/{id}', [App\Http\Controllers\AdminController::class, 'deleteHospital'])->name('admin.hospitals.delete');
    
    // Vaccines Management
    Route::get('/vaccines', [App\Http\Controllers\AdminController::class, 'vaccines'])->name('admin.vaccines');
    Route::post('/vaccines', [App\Http\Controllers\AdminController::class, 'storeVaccine'])->name('admin.vaccines.store');
    Route::post('/vaccines/delete/{id}', [App\Http\Controllers\AdminController::class, 'deleteVaccine'])->name('admin.vaccines.delete');
    Route::post('/vaccines/toggle/{id}', [App\Http\Controllers\AdminController::class, 'toggleVaccineStatus'])->name('admin.vaccines.toggle');

    // Parent Requests Management
    Route::get('/requests', [App\Http\Controllers\AdminController::class, 'requests'])->name('admin.requests');
    Route::post('/requests/approve/{id}', [App\Http\Controllers\AdminController::class, 'approveRequest'])->name('admin.requests.approve');
    Route::post('/requests/reject/{id}', [App\Http\Controllers\AdminController::class, 'rejectRequest'])->name('admin.requests.reject');

    // All Children, Bookings, Dates & Reports
    Route::get('/children', [App\Http\Controllers\AdminController::class, 'allChildren'])->name('admin.children');
    Route::get('/bookings', [App\Http\Controllers\AdminController::class, 'allBookings'])->name('admin.bookings');
    Route::get('/vaccination-dates', [App\Http\Controllers\AdminController::class, 'vaccinationDates'])->name('admin.dates');
    Route::get('/vaccination-reports', [App\Http\Controllers\AdminController::class, 'vaccinationReports'])->name('admin.reports');
}); 

// --- PARENT ROUTES ---
Route::middleware(['auth', 'role:parent'])->prefix('parent')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\ParentController::class, 'dashboard'])->name('parent.dashboard');
    Route::post('/delete-child/{id}', [App\Http\Controllers\ParentController::class, 'deleteChild'])->name('parent.child.delete');
    
    // Child Management
    Route::get('/add-child', [App\Http\Controllers\ParentController::class, 'createChild'])->name('parent.child.create');
    Route::post('/add-child', [App\Http\Controllers\ParentController::class, 'storeChild'])->name('parent.child.store');
    Route::get('/my-children', [App\Http\Controllers\ParentController::class, 'myChildren'])->name('parent.children');
    Route::get('/edit-child/{id}', [App\Http\Controllers\ParentController::class, 'editChild'])->name('parent.child.edit');
    Route::post('/update-child/{id}', [App\Http\Controllers\ParentController::class, 'updateChild'])->name('parent.child.update');
    
    // Hospital Booking & Requests
    Route::get('/book', [App\Http\Controllers\ParentController::class, 'bookAppointment'])->name('parent.book');
    Route::post('/book', [App\Http\Controllers\ParentController::class, 'storeAppointment'])->name('parent.book.store');
    Route::get('/my-requests', [App\Http\Controllers\ParentController::class, 'myRequests'])->name('parent.requests');

    // History, Dates & Profile
    Route::get('/history', [App\Http\Controllers\ParentController::class, 'vaccinationHistory'])->name('parent.history');
    Route::get('/vaccination-dates', [App\Http\Controllers\ParentController::class, 'vaccinationDates'])->name('parent.dates');
    Route::get('/profile', [App\Http\Controllers\ParentController::class, 'editProfile'])->name('parent.profile');
    Route::post('/profile', [App\Http\Controllers\ParentController::class, 'updateProfile'])->name('parent.profile.update');
});

// --- HOSPITAL ROUTES ---
Route::middleware(['auth', 'role:hospital'])->prefix('hospital')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\HospitalController::class, 'dashboard'])->name('hospital.dashboard');
    Route::post('/update-status/{id}', [App\Http\Controllers\HospitalController::class, 'updateStatus'])->name('hospital.update.status');
});

// --- PROFILE ROUTES (Default Laravel) ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';