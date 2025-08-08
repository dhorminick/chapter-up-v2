<?php

use App\Http\Controllers\Backend\BackendController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\MeetingDetailController;
use App\Http\Controllers\MembersController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\paymentController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingContoller;
use App\Http\Middleware\admin;
use App\Http\Middleware\user;
use App\Mail\WelcomeMail;
use App\Http\Middleware\IsAdminLogin;

use Illuminate\Support\Facades\Artisan;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Auth Routes
require __DIR__ . '/auth.php';

Route::get('/deploy-hook/{key}', function ($key) {
    if ($key !== env('DEPLOY_KEY')) {
        abort(403, 'Unauthorized');
    }

    Artisan::call('config:cache');
    Artisan::call('route:cache');
    Artisan::call('view:cache');

    return 'Deployment commands executed successfully.';
});


// Language Switch
Route::get('language/{language}', [LanguageController::class, 'switch'])->name('language.switch');

Route::get('dashboard', 'App\Http\Controllers\Frontend\FrontendController@index')->name('dashboard');
/*
*
* Frontend Routes
*
* --------------------------------------------------------------------
*/
Route::group(['namespace' => 'Frontend', 'as' => 'frontend.'], function () {
    Route::get('/', 'FrontendController@index')->name('index');
    Route::group(['middleware' => ['auth']], function () {
        /*
        *
        *  Users Routes
        *
        * ---------------------------------------------------------------------
        */
        $module_name = 'users';
        $controller_name = 'UserController';
        Route::get('profile/{id}', ['as' => "$module_name.profile", 'uses' => "$controller_name@profile"]);
        Route::get('profile/{id}/edit', ['as' => "$module_name.profileEdit", 'uses' => "$controller_name@profileEdit"]);
        Route::patch('profile/{id}/edit', ['as' => "$module_name.profileUpdate", 'uses' => "$controller_name@profileUpdate"]);
        Route::get('profile/changePassword/{username}', ['as' => "$module_name.changePassword", 'uses' => "$controller_name@changePassword"]);
        Route::patch('profile/changePassword/{username}', ['as' => "$module_name.changePasswordUpdate", 'uses' => "$controller_name@changePasswordUpdate"]);
        Route::get("$module_name/emailConfirmationResend/{id}", ['as' => "$module_name.emailConfirmationResend", 'uses' => "$controller_name@emailConfirmationResend"]);
        Route::delete("$module_name/userProviderDestroy", ['as' => "$module_name.userProviderDestroy", 'uses' => "$controller_name@userProviderDestroy"]);
    });
});

/*
*
* Backend Routes
* These routes need view-backend permission
* --------------------------------------------------------------------
*/
Route::group(['namespace' => 'App\Http\Controllers\Backend', 'prefix' => 'admin', 'as' => 'backend.', 'middleware' => ['auth', 'can:view_backend']], function () {

    /**
     * Backend Dashboard
     * Namespaces indicate folder structure.
     */
    Route::get('/', 'BackendController@index')->name('home');
    // Route::get('dashboard', 'BackendController@index')->name('dashboard');
    Route::get('dashboard', [BackendController::class, 'index'])->name('dashboard');


    /*
     *
     *  Settings Routes
     *
     * ---------------------------------------------------------------------
     */
    Route::group(['middleware' => ['permission:edit_settings']], function () {
        $module_name = 'settings';
        $controller_name = 'SettingController';
        Route::get("$module_name", "$controller_name@index")->name("$module_name");
        Route::post("$module_name", "$controller_name@store")->name("$module_name.store");
    });

    /*
    *
    *  Notification Routes
    *
    * ---------------------------------------------------------------------
    */
    $module_name = 'notifications';
    $controller_name = 'NotificationsController';
    Route::get("$module_name", ['as' => "$module_name.index", 'uses' => "$controller_name@index"]);
    Route::get("$module_name/markAllAsRead", ['as' => "$module_name.markAllAsRead", 'uses' => "$controller_name@markAllAsRead"]);
    Route::delete("$module_name/deleteAll", ['as' => "$module_name.deleteAll", 'uses' => "$controller_name@deleteAll"]);
    Route::get("$module_name/{id}", ['as' => "$module_name.show", 'uses' => "$controller_name@show"]);

    /*
    *
    *  Backup Routes
    *
    * ---------------------------------------------------------------------
    */
    $module_name = 'backups';
    $controller_name = 'BackupController';
    Route::get("$module_name", ['as' => "$module_name.index", 'uses' => "$controller_name@index"]);
    Route::get("$module_name/create", ['as' => "$module_name.create", 'uses' => "$controller_name@create"]);
    Route::get("$module_name/download/{file_name}", ['as' => "$module_name.download", 'uses' => "$controller_name@download"]);
    Route::get("$module_name/delete/{file_name}", ['as' => "$module_name.delete", 'uses' => "$controller_name@delete"]);

    /*
    *
    *  Roles Routes
    *
    * ---------------------------------------------------------------------
    */
    $module_name = 'roles';
    $controller_name = 'RolesController';
    Route::resource("$module_name", "$controller_name");

    /*
    *
    *  Users Routes
    *
    * ---------------------------------------------------------------------
    */
    $module_name = 'users';
    $controller_name = 'UserController';
    Route::get("$module_name/profile/{id}", ['as' => "$module_name.profile", 'uses' => "$controller_name@profile"]);
    Route::get("$module_name/profile/{id}/edit", ['as' => "$module_name.profileEdit", 'uses' => "$controller_name@profileEdit"]);
    Route::patch("$module_name/profile/{id}/edit", ['as' => "$module_name.profileUpdate", 'uses' => "$controller_name@profileUpdate"]);
    Route::get("$module_name/emailConfirmationResend/{id}", ['as' => "$module_name.emailConfirmationResend", 'uses' => "$controller_name@emailConfirmationResend"]);
    Route::delete("$module_name/userProviderDestroy", ['as' => "$module_name.userProviderDestroy", 'uses' => "$controller_name@userProviderDestroy"]);
    Route::get("$module_name/profile/changeProfilePassword/{id}", ['as' => "$module_name.changeProfilePassword", 'uses' => "$controller_name@changeProfilePassword"]);
    Route::patch("$module_name/profile/changeProfilePassword/{id}", ['as' => "$module_name.changeProfilePasswordUpdate", 'uses' => "$controller_name@changeProfilePasswordUpdate"]);
    Route::get("$module_name/changePassword/{id}", ['as' => "$module_name.changePassword", 'uses' => "$controller_name@changePassword"]);
    Route::patch("$module_name/changePassword/{id}", ['as' => "$module_name.changePasswordUpdate", 'uses' => "$controller_name@changePasswordUpdate"]);
    Route::get("$module_name/trashed", ['as' => "$module_name.trashed", 'uses' => "$controller_name@trashed"]);
    Route::patch("$module_name/trashed/{id}", ['as' => "$module_name.restore", 'uses' => "$controller_name@restore"]);
    Route::get("$module_name/index_data", ['as' => "$module_name.index_data", 'uses' => "$controller_name@index_data"]);
    Route::get("$module_name/index_list", ['as' => "$module_name.index_list", 'uses' => "$controller_name@index_list"]);
    Route::resource("$module_name", "$controller_name");
    Route::patch("$module_name/{id}/block", ['as' => "$module_name.block", 'uses' => "$controller_name@block", 'middleware' => ['permission:block_users']]);
    Route::patch("$module_name/{id}/unblock", ['as' => "$module_name.unblock", 'uses' => "$controller_name@unblock", 'middleware' => ['permission:block_users']]);
});


// login
Route::get('admin', [AdminController::class, 'Index']);
Route::post('login', [AdminController::class, 'Login']);
Route::get('admin/logout', [AdminController::class, 'Logout']);

Route::group(['middleware' => ['admin']], function () {

    // user
    Route::get('candidate', [CandidateController::class, 'index'])->name('candidate');
    Route::get('candidate/create', [CandidateController::class, 'create'])->name('candidate.create');
    Route::get('candidate/show/{adminModel}', [CandidateController::class, 'show'])->name('candidate.show');
    Route::post('candidate/store', [CandidateController::class, 'store'])->name('candidate.store');
    Route::delete('candidate/delete/{user}', [CandidateController::class, 'destroy'])->name('candidate.destroy');

    // Meetings
    Route::get('meetings', [MeetingController::class, 'index'])->name('meetings');
    Route::get('meetings/create', [MeetingController::class, 'create'])->name('meetings.create');
    Route::post('meetings/store', [MeetingController::class, 'store'])->name('meetings.store');
    Route::delete('meetings/delete/{user}', [MeetingController::class, 'destroy'])->name('meetings.destroy');
    Route::get('meetings/edit/{meetingModel}', [MeetingController::class, 'edit'])->name('meetings.edit');
    Route::put('meetings/update/{meetingModel}', [MeetingController::class, 'update'])->name('meetings.update');


    //Meetings Details
    Route::get('meetingdetail', [MeetingDetailController::class, 'index'])->name('meetingdetail');
    Route::post('meetingdetail/store', [MeetingDetailController::class, 'store'])->name('meetingdetail.store');

    //Package
    Route::get('package', [PackageController::class, 'index'])->name('package');
    Route::get('package/create', [PackageController::class, 'create'])->name('package.create');
    Route::post('package/store', [PackageController::class, 'store'])->name('package.store');
    Route::delete('package/delete/{packageModel}', [PackageController::class, 'destroy'])->name('package.destroy');
    Route::get('package/edit/{packageModel}', [PackageController::class, 'edit'])->name('package.edit');
    Route::put('package/update/{packageModel}', [PackageController::class, 'update'])->name('package.update');

    //Features
    Route::get('feature', [FeatureController::class, 'index'])->name('feature');
    Route::get('feature/create', [FeatureController::class, 'create'])->name('feature.create');
    Route::post('feature/store', [FeatureController::class, 'store'])->name('feature.store');
    Route::delete('feature/delete/{featureModel}', [FeatureController::class, 'destroy'])->name('feature.destroy');

    //Groups
    Route::get('allgroup', [GroupController::class, 'index'])->name('allgroup');
    Route::get('allgroup/create', [GroupController::class, 'create'])->name('allgroup.create');
    Route::post('allgroup/store', [GroupController::class, 'store'])->name('allgroup.store');
    Route::delete('allgroup/delete/{groupModel}', [GroupController::class, 'destroy'])->name('allgroup.destroy');
    Route::get('allgroup/edit/{groupModel}', [GroupController::class, 'edit'])->name('allgroup.edit');
    Route::put('allgroup/update/{groupModel}', [GroupController::class, 'update'])->name('allgroup.update');

    //Blogs
    Route::get('blogs', [BlogController::class, 'index'])->name('blogs');
    Route::get('blog/create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('blog/store', [BlogController::class, 'store'])->name('blog.store');
    Route::get('blog/edit/{Blogs}', [BlogController::class, 'edit'])->name('blog.edit');
    Route::put('blog/update/{Blogs}', [BlogController::class, 'update'])->name('blog.update');
    Route::delete('blog/delete/{Blogs}', [BlogController::class, 'destroy'])->name('blog.destroy');

    // settings
    Route::get('setting', [SettingContoller::class, 'index'])->name('setting');
    Route::get('setting/edit', [SettingContoller::class, 'edit'])->name('setting.edit');
    Route::put('setting/update/{settingModel}', [SettingContoller::class, 'update'])->name('setting.update');

    //Members Group
    Route::get('members', [MembersController::class, 'index'])->name('members');
    Route::post('members/store', [MembersController::class, 'store'])->name('members.store');

    //Doctors
    Route::get('doctor', [DoctorController::class, 'index'])->name('doctor');
    Route::get('doctor/create', [DoctorController::class, 'create'])->name('doctor.create');
    Route::post('doctor/store', [DoctorController::class, 'store'])->name('doctor.store');
    Route::get('doctor/edit/{doctorModel}', [DoctorController::class, 'edit'])->name('doctor.edit');
    Route::put('doctor/update/{doctorModel}', [DoctorController::class, 'update'])->name('doctor.update');
    Route::delete('doctor/delete/{doctorModel}', [DoctorController::class, 'destroy'])->name('doctor.destroy');
});




//Front-end
Route::get('/home', [HomeController::class, 'index'])->name('index.home');
Route::get('/terms', [HomeController::class, 'terms'])->name('index.terms');
Route::get('/about', [HomeController::class, 'about'])->name('index.about');
Route::get('/login', [HomeController::class, 'signin'])->name('index.signin');
Route::get('/register', [HomeController::class, 'signup'])->name('index.signup');
Route::get('/faq', [HomeController::class, 'faq'])->name('index.faq');
Route::get('/price', [HomeController::class, 'price'])->name('index.price');
Route::get('/meet', [HomeController::class, 'meet'])->name('index.meet');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('index.privacy');
Route::get('/group', [HomeController::class, 'group'])->name('index.group');
Route::get('/contact', [HomeController::class, 'contact'])->name('index.contact');


Route::controller(HomeController::class)->group(function () {
    Route::get('/home',  'index')->name('index.home');
    Route::get('/terms',  'terms')->name('index.terms');
    Route::get('/about',  'about')->name('index.about');
    Route::get('/faq',  'faq')->name('index.faq');
    Route::get('/price',  'price')->name('index.price');
    Route::get('/meet',  'meet')->name('index.meet');
    Route::get('/privacy',  'privacy')->name('index.privacy');
    Route::get('/group',  'group')->name('index.group');
    Route::get('/contact',  'contact')->name('index.contact');
});

Route::controller(ClientController::class)->group(function () {
    Route::get('client',  'Index');
    Route::get('dashboard', 'dashboard')->name('client.dashboard');
    Route::post('client-login', 'Login')->name('client.login');
    Route::get('register', 'registration')->name('client.register');
    Route::get('client/logout', 'Logout')->name('client.signout');
    Route::post('client/store', 'store')->name('client.store');
    Route::get('/doctors',  'Doctors')->name('doctors');
});
// Sign Up as Doctor
Route::controller(ClientController::class)->group(function () {
    Route::get('doctor-register', 'DoctorRegistration')->name('doctor.register');
    Route::post('doctor-store', 'DoctorStore')->name('doctor.store.client');
    Route::get('doctor-groups', 'DoctorGroups')->name('doctor.groups');
    Route::post('groups-store', 'DoctorGroupsStore')->name('doctor.groups.store');
    Route::get('doctor-availability/{id}', 'DoctorAvailability')->name('doctor.availability');
    Route::post('doctor-availability/store', 'DoctorAvailabilityStore')->name('doctor.availability.store');
    // For Dashboard
    Route::get('doctor/blog',  'DoctorshowBlog')->name('doctor.dashboard.dashboardblog');
    Route::get('doctor/blog-detail/{bid}',  'DoctorblogDetail')->name('doctor.dashboard.blog-detail');
});
// Doctor Module ends here

Route::controller(QuestionnaireController::class)->group(function () {
    Route::get('/form',  'form')->name('ques.form');
    Route::post('/catagory',  'catagory')->name('ques.catagory');
    Route::get('/divorce',  'divorce')->name('ques.divorce');
    Route::get('/toxic',  'toxic')->name('ques.toxic');
    Route::get('/grief',  'grief')->name('ques.grief');
    Route::get('/addiction',  'addiction')->name('ques.addiction');
    Route::post('/ques-save', 'store')->name('ques-store');
});
Route::controller(paymentController::class)->group(function () {

    Route::get('/payment',  'index')->name('payment.form');

    Route::get('payment/{did}',  'index');
    Route::get('plan/{pid}',  'plan')->name('client.plan');
    Route::post('/pay',  'Payment')->name('client.payment');
    Route::post('/paypal',  'paypal')->name('client.paypal');
    Route::get('/circle',  'circles')->name('client.circles');
    Route::get('/complete',  'welcome')->name('client.welcome');
    // user-dashboard packages
    Route::get('/my-package',  'Userplan')->name('client.user.packages');
});




Route::group(['middleware' => ['user']], function () {

    //User Profile routes in client Dashboard
    Route::get('profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('profile/create', [ProfileController::class, 'create'])->name('profile.create');
    Route::post('profile/store', [ProfileController::class, 'store'])->name('profile.store');
    Route::get('profile/edit/{adminModel}', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile/update/{adminModel}', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile/delete/{doctorModel}', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('password', [ProfileController::class, 'showpassword'])->name('password');
    Route::put('updatepassword/{admin}', [ProfileController::class, 'updatepassword'])->name('updatepassword');
    // user Dashboard
    Route::controller(UserDashboardController::class)->group(function () {
        Route::get('blog',  'showBlog')->name('dashboard.dashboardblog');
        Route::get('blog-detail/{bid}',  'blogDetail')->name('dashboard.blog-detail');
        Route::get('inbox',  'inbox')->name('dashboard.inbox');
        Route::get('chat',  'chat')->name('dashboard.chat');
    });
    // Client Side Events
    Route::controller(CalendarController::class)->group(function () {
        Route::get('/fullcalender',  'index')->name('client.fullcalendar');
        Route::post('/fullcalenderAjax',  'ajax')->name('client.fullcalendar-post');
    });
});
