<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UsersController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AccountController;

// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });

// // Route::get('/', function () {
// //     return view('login_user');
// // });

// Route::get('/dashboard', function () {
//     return Inertia::render('Dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

// require __DIR__.'/auth.php';



// Route::get('/app/{any?}', function () {
//     return view('spa'); // Vue app after login
// })->where('any', '.*');

// Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::get('/check-db', function () {
    if (DB::connection()->getDatabaseName()) {
        return "Connected to database: " . DB::connection()->getDatabaseName();
    } else {
        return "Not connected to any database.";
    }
});


Route::inertia("/", 'Welcome')->name('welcome');

Route::inertia("/login_user", 'Login_User')->name('login');
Route::post('/login/check', [LoginController::class, 'check'])->name('login.check');

Route::inertia("/login_employee", 'Login_employee')->name('login_employee');

Route::inertia("/login_moderator", 'Admin/Login_Moderator')->name('login_moderator');

Route::inertia("/login_approver", 'Admin/Login_Approver')->name('login_approver');

Route::inertia("/login_treasurer", 'Admin/Login_Treasurer')->name('login_treasurer');

Route::inertia("/login_admin", 'Admin/Login_Admin')->name('login_admin');

Route::inertia('/find_account_user', 'Find_Account_User')->name('find_account_user');
Route::post('/account/update', [AccountController::class, 'update'])->name('account.update');

Route::inertia("/register_employee", 'Auth/Register_Employee')->name('registration_employee');

Route::inertia("/register_resident", 'Auth/Register_Resident')->name('registration_resident');
Route::post("/register_resident", [UsersController::class, 'store'])->name('register_resident.store');

Route::inertia("/guest_discussion", 'Guest_Discussion')->name('guest_discussion');

Route::inertia("/guest_announcement", 'Guest_Announcement')->name('guest_announcement');


// Resident Routes
Route::inertia("/discussion", 'User/Resident/R_Discussion')->name('discussion_resident');

Route::inertia("/r_discussion_addpost", 'User/Resident/R_Discussion_AddPost')->name('discussion_addpost_resident');

Route::inertia("/r_announcement", 'User/Resident/R_Announcement')->name('announcement_resident');

Route::inertia("/r_announcement_clickpost", 'User/Resident/R_Announcement_ClickPost')->name('announcement_clickpost_resident');

Route::inertia("/r_document_request_select", 'User/Resident/R_Document_Request_Select')->name('document_request_select_resident');

Route::inertia("/r_document_request_description", 'User/Resident/R_Document_Request_Description')->name('document_request_description_resident');

Route::inertia("/r_document_request_form", 'User/Resident/R_Document_Request_Form')->name('document_request_form_resident');

Route::inertia("/r_document_request_submission", 'User/Resident/R_Document_Request_Submission')->name('document_request_submission_resident');

Route::inertia("/r_notification_activities", 'User/Resident/R_Notification_Activities')->name('notification_activities_resident');

Route::inertia("/r_notification_request", 'User/Resident/R_Notification_Request')->name('notification_request_resident');

Route::inertia("/r_notification_pick_info", 'User/Resident/R_Notification_Pick_Info')->name('notification_pick_info_resident');

Route::inertia("/r_profile", 'User/Resident/R_Profile')->name('profile_resident');

Route::inertia("/r_help_center", 'User/Resident/R_Help_Center')->name('help_center_resident');

// Employee Routes
Route::inertia("/e_discussion", 'User/Employee/E_Discussion')->name('discussion_employee');

Route::inertia("/e_discussion_addpost", 'User/Employee/E_Discussion_AddPost')->name('discussion_addpost_employee');

Route::inertia("/e_announcement", 'User/Employee/E_Announcement')->name('announcement_employee');

Route::inertia("/e_announcement_addpost", 'User/Employee/E_Announcement_AddPost')->name('announcement_addpost_employee');

Route::inertia("/e_announcement_clickpost", 'User/Employee/E_Announcement_ClickPost')->name('announcement_clickpost_employee');

Route::inertia("/e_document_request_select", 'User/Employee/E_Document_Request_Select')->name('document_request_select_employee');

Route::inertia("/e_document_request_description", 'User/Employee/E_Document_Request_Description')->name('document_request_description_employee');

Route::inertia("/e_document_request_form", 'User/Employee/E_Document_Request_Form')->name('document_request_form_employee');

Route::inertia("/e_document_request_submission", 'User/Employee/E_Document_Request_Submission')->name('document_request_submission_employee');

Route::inertia("/e_notification_activities", 'User/Employee/E_Notification_Activities')->name('notification_activities_employee');

Route::inertia("/e_notification_request", 'User/Employee/E_Notification_Request')->name('notification_request_employee');

Route::inertia("/e_notification_pick_info", 'User/Employee/E_Notification_Pick_Info')->name('notification_pick_info_employee');

Route::inertia("/e_profile", 'User/Employee/E_Profile')->name('profile_employee');

Route::inertia("/e_help_center", 'User/Employee/E_Help_Center')->name('help_center_employee');

// Moderator Routes
Route::inertia("/m_dashboard", 'Admin/Moderator/M_Dashboard')->name('dashboard_moderator');

Route::inertia("/m_postrequest", 'Admin/Moderator/M_PostRequest')->name('postRequest_moderator');

Route::inertia("/m_report", 'Admin/Moderator/M_Report')->name('report_moderator');

Route::inertia("/m_users", 'Admin/Moderator/M_Users')->name('users_moderator');

Route::inertia("/m_history", 'Admin/Moderator/M_History')->name('history_moderator');


// Approver Routes
Route::inertia("/a_dashboard", 'Admin/Approver/A_Dashboard')->name('dashboard_approver');

Route::inertia("/a_document_request", 'Admin/Approver/A_Document_Request')->name('document_request_approver');

Route::inertia("/a_register_requests", 'Admin/Approver/A_Register_Requests')->name('register_request_approver');

Route::inertia("/a_history", 'Admin/Approver/A_History')->name('history_approver');

// Treasurer Routes
Route::inertia("/t_dashboard", 'Admin/Treasurer/T_Dashboard')->name('dashboard_treasurer');

Route::inertia("/t_view_payment", 'Admin/Treasurer/T_View_Payment')->name('view_payment_treasurer');

// System Admin Route
Route::inertia("/s_dashboard", 'Admin/System_Admin/S_Dashboard')->name('dashboard_admin');

Route::inertia("/s_history", 'Admin/System_Admin/S_History')->name('history_admin');

Route::inertia("/s_users", 'Admin/System_Admin/S_Users')->name('users_admin');

Route::inertia("/s_register_request", 'Admin/System_Admin/S_Register_Request')->name('register_request_admin');

