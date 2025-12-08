<?php

use App\Libraries\Globallibrary;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\HomeController;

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

define("PROJECT_NAME", "JPS");
//define("ADMIN", "admin");
define("ADMIN", RouteServiceProvider::HOME);

define("RESOURCES_UPLOADS", "resources/uploads");

define("RESOURCES_GLOBAL_ASSETS", "resources/global_assets");
define("asset('pages", "resources/backend_assets");
define("RESOURCES_FRONT_ASSETS", "resources/frontend_assets");


define("VIEWS_BACKEND", "backend");
define("RESOURCES_VIEWS_BACKEND", "resources/views/" . VIEWS_BACKEND);
define("VIEWS_FRONTEND", "frontend");
define("RESOURCES_VIEWS_FRONTEND", "resources/views/" . VIEWS_FRONTEND);

define("BACKEND_FLASH_MESSAGE", VIEWS_BACKEND . ".flash_message");
define("FRONTEND_FLASH_MESSAGE", VIEWS_FRONTEND . ".flash_message");

define('FRONT_BASE_URL', url('/'));
define('ADMIN_BASE_URL', url(ADMIN));

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('backend-js/{path}', function ($path) {
    $fullPath = resource_path('views/backend/' . $path);

    if (!file_exists($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath, [
        'Content-Type' => 'application/javascript'
    ]);
})->where('path', '.*');

Route::get('resources/uploads/{path}', function ($path) {
    // make sure we only keep the part after "uploads/"
    $relativePath = ltrim(str_replace('resources/', '', 'resources/uploads/' . $path), '/');

    $file = base_path($relativePath); // base_path since "resources/uploads" is not in resource_path()

    if (!file_exists($file)) {
        abort(404, "File not found: " . $file);
    }

    return response()->file($file, [
        'Content-Type' => \Illuminate\Support\Facades\File::mimeType($file)
    ]);
})->where('path', '.*');

/////////// START FOR FRONTEND SECTION PART //////////////////////
Route::group(['prefix' => '/'], function () {

    Route::any('language', ['as' => 'language', 'Middleware' => 'LanguageSwitcher', 'uses' => 'LanguageController@languageSwitcher']);
    Route::any('clear', ['as' => 'clear', 'uses' => 'LanguageController@clearlang']);
    Route::any('currency', ['as' => 'currency', 'Middleware' => 'CurrencySwitcher', 'uses' => 'CurrencyController@currencySwitcher']);
    ///////  START FOR Cache Clear SECTION PART /////////////////
    Route::any('clear-cache', 'HomeController@clearCache');
    //    define("STDOUT", fopen('log.txt', 'w')); // generate log.txt file in project file
    ///////  START FOR Cache Clear SECTION PART /////////////////
    ///////  START FOR FRONTEND CmsController SECTION PART /////////////////
    Route::any('/', 'HomeController@index');
    Route::any('index', 'HomeController@index');
    Route::get('refresh_captcha', 'CmsController@refreshCaptcha')->name('refresh_captcha');
    // Route::any('user_auto_login/{user_id}', 'Auth\LoginController@showUserLoginForm');
    Route::any('user_auto_login_1/{user_id}/{booking_id}', 'Auth\LoginController@showUserLoginFormMain');
    Route::any('user_auto_login/{user_id}/{booking_id}', 'Auth\LoginController@showUserLoginForm');
    Route::post('driver_auto_login', 'Auth\LoginController@user_auto_login');
    Route::group(['prefix' => 'error', 'as' => 'error_'], function () {
        Route::get('401', 'BackErrorController@back_error_401');
        Route::get('404', 'BackErrorController@back_error_404');
        Route::get('419', 'BackErrorController@back_error_419');
        Route::get('429', 'BackErrorController@back_error_429');
        Route::get('500', 'BackErrorController@back_error_500');
        Route::get('503', 'BackErrorController@back_error_503');
    });
});
/////////// END FOR FRONTEND SECTION PART //////////////////////

Auth::routes();
//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/////////// START FOR BACKEND SECTION PART //////////////////////
Route::group(['prefix' => ADMIN, 'middleware' => 'auth'], function () {

    // Route::post('user_auto_login', 'Auth\LoginController@user_auto_login');

    Route::any('checkLogin', 'Auth\LoginController@checkLogin');
    //    Route::get('logout', 'DashboardController@index');
    // Route::post('login', 'Auth\LoginController@login');
    Route::get('logout', 'Auth\LoginController@logout');
    Route::get('/', 'DashboardController@index');
    Route::get('dashboard', 'DashboardController@index');

    //////// BACK ERROR MESSAGE START ///////////////////////////////////////
    Route::group(['prefix' => 'error', 'as' => 'error_'], function () {
        Route::get('401', 'BackErrorController@back_error_401');
        Route::get('404', 'BackErrorController@back_error_404');
        Route::get('419', 'BackErrorController@back_error_419');
        Route::get('429', 'BackErrorController@back_error_429');
        Route::get('500', 'BackErrorController@back_error_500');
        Route::get('503', 'BackErrorController@back_error_503');
    });
    //////// BACK ERROR MESSAGE END ///////////////////////////////////////
    Route::group(['prefix' => 'cache', 'as' => 'cache_'], function () {
        Route::any('list', 'CacheController@index');
        Route::any('clear', 'CacheController@clearCache');
    });


    //modules System_infoController
    Route::group(['prefix' => 'system_info', 'middleware' => 'auth', 'as' => 'system_info_'], function () {
        Route::any('list', ['as' => 'list', 'uses' => 'System_infoController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'System_infoController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'System_infoController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'System_infoController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'System_infoController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'System_infoController@delete_selected']);
    });
    //modules System_info_fileController
    Route::group(['prefix' => 'system_info_file', 'middleware' => 'auth', 'as' => 'system_info_file_'], function () {
        Route::any('list', ['as' => 'list', 'uses' => 'System_info_fileController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'System_info_fileController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'System_info_fileController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'System_info_fileController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'System_info_fileController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'System_info_fileController@delete_selected']);
    });

    //modules UserController
    Route::group(['prefix' => 'user', 'as' => 'user_'], function () {
        Route::get('/', ['as' => 'list', 'uses' => 'UserController@index']);
        Route::get('list', ['as' => 'list', 'uses' => 'UserController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'UserController@form']);
        Route::post('add_user', ['as' => 'add_user', 'uses' => 'UserController@add_user']);
        Route::any('edit/{security_key?}', ['as' => 'edit', 'uses' => 'UserController@form']);
        Route::post('edit_user', ['as' => 'edit_user', 'uses' => 'UserController@edit_user']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'UserController@updateStatus']);
        Route::any('reset', ['as' => 'reset', 'uses' => 'UserController@reset']);
        Route::any('viewdetail/{id}', ['as' => 'view_detail', 'uses' => 'UserController@viewdetail']);

        Route::any('checkpassword', ['as' => 'checkpassword', 'uses' => 'UserController@checkpassword']);
        Route::any('change_profile_password', ['as' => 'change_profile_password', 'uses' => 'UserController@change_profile_password']);
        Route::any('change_user_profile_password/{user_id?}', ['as' => 'change_user_profile_password', 'uses' => 'UserController@change_user_profile_password']);
        Route::any('change_user_profile_image/{user_id?}', ['as' => 'change_user_profile_image', 'uses' => 'UserController@change_user_profile_image']);

        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'UserController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'UserController@delete_selected']);
        Route::any('restore', ['as' => 'ajax_restore_id', 'uses' => 'UserController@restore']);
        Route::any('checkemail', ['as' => 'checkemail', 'uses' => 'UserController@checkemail']);
        Route::any('checkusername', ['as' => 'checkusername', 'uses' => 'UserController@checkusername']);
        Route::any('checkuseremail', ['as' => 'checkuseremail', 'uses' => 'UserController@checkuseremail']);
        Route::any('rolechange', ['as' => 'rolechange', 'uses' => 'UserController@rolechange']);
        Route::any('roles', ['as' => 'roles', 'uses' => 'UserController@roles']);
    });
    Route::group(['prefix' => 'vendor', 'middleware' => 'auth', 'as' => 'vendor_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'VendorController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'VendorController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'VendorController@form']);
    });
    Route::group(['prefix' => 'driver', 'middleware' => 'auth', 'as' => 'driver_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'DriverController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'DriverController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'DriverController@form']);
    });
    Route::group(['prefix' => 'supplier', 'middleware' => 'auth', 'as' => 'supplier_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'SupplierController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'SupplierController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'SupplierController@form']);
    });

    //modules CmsController
    Route::group(['prefix' => 'cms', 'as' => 'cms_'], function () {
        Route::get('/', ['as' => 'list', 'uses' => 'CmsController@index']);
        Route::get('list', ['as' => 'list', 'uses' => 'CmsController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'CmsController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'CmsController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'CmsController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'CmsController@delete']);
        Route::any('upload_editor_files', ['as' => 'upload_editor_files', 'uses' => 'CmsController@upload_editor_files']);
    });

    //modules Page_limitController
    Route::group(['prefix' => 'page_limit', 'middleware' => 'auth', 'as' => 'page_limit_'], function () {
        Route::any('list', ['as' => 'list', 'uses' => 'Page_limitController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'Page_limitController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'Page_limitController@form']);
        Route::any('shorting', ['as' => 'shorting', 'uses' => 'Page_limitController@shorting']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'Page_limitController@delete']);
    });
    Route::group(['prefix' => 'default_limit', 'middleware' => 'auth', 'as' => 'default_limit_'], function () {
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'Page_limitController@default_limit']);
    });

    //modules LanguageController
    Route::group(['prefix' => 'language', 'middleware' => 'auth', 'as' => 'language_'], function () {
        Route::any('list', ['as' => 'list', 'uses' => 'LanguageController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'LanguageController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'LanguageController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'LanguageController@updateStatus']);
        Route::any('default_status_update', ['as' => 'ajax_default_status_update', 'uses' => 'LanguageController@updateDefaultStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'LanguageController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'LanguageController@delete_selected']);
    });
    //modules CurrencyController
    Route::group(['prefix' => 'currency', 'middleware' => 'auth', 'as' => 'currency_'], function () {
        Route::any('list', ['as' => 'list', 'uses' => 'CurrencyController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'CurrencyController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'CurrencyController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'CurrencyController@updateStatus']);
        Route::any('default_status_update', ['as' => 'ajax_default_status_update', 'uses' => 'CurrencyController@updateDefaultStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'CurrencyController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'CurrencyController@delete_selected']);
    });

    //modules Image_sizeController
    Route::group(['prefix' => 'image_size', 'middleware' => 'auth', 'as' => 'image_size_'], function () {
        Route::any('list', ['as' => 'list', 'uses' => 'Image_sizeController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'Image_sizeController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'Image_sizeController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'Image_sizeController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'Image_sizeController@delete']);
    });
    //modules RolesController
    Route::group(['prefix' => 'roles', 'middleware' => 'auth', 'as' => 'roles_'], function () {
        Route::any('list', ['as' => 'list', 'uses' => 'RolesController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'RolesController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'RolesController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'RolesController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'RolesController@delete']);
    });

    Route::group(['prefix' => 'vehicle_type', 'middleware' => 'auth', 'as' => 'vehicle_type_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'Vehicle_typeController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'Vehicle_typeController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'Vehicle_typeController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'Vehicle_typeController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'Vehicle_typeController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'Vehicle_typeController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'Vehicle_typeController@delete_selected']);
    });
    Route::group(['prefix' => 'luggage_type', 'middleware' => 'auth', 'as' => 'luggage_type_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'Luggage_typeController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'Luggage_typeController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'Luggage_typeController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'Luggage_typeController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'Luggage_typeController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'Luggage_typeController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'Luggage_typeController@delete_selected']);
    });
    Route::group(['prefix' => 'fuel_type', 'middleware' => 'auth', 'as' => 'fuel_type_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'Fuel_typeController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'Fuel_typeController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'Fuel_typeController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'Fuel_typeController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'Fuel_typeController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'Fuel_typeController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'Fuel_typeController@delete_selected']);
    });
    Route::group(['prefix' => 'body_style_type', 'middleware' => 'auth', 'as' => 'body_style_type_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'Body_style_typeController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'Body_style_typeController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'Body_style_typeController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'Body_style_typeController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'Body_style_typeController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'Body_style_typeController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'Body_style_typeController@delete_selected']);
    });
    Route::group(['prefix' => 'child_type', 'middleware' => 'auth', 'as' => 'child_type_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'Child_typeController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'Child_typeController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'Child_typeController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'Child_typeController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'Child_typeController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'Child_typeController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'Child_typeController@delete_selected']);
    });
    Route::group(['prefix' => 'note', 'middleware' => 'auth', 'as' => 'note_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'NoteController@index']);
        Route::any('date-list', ['as' => 'date_list', 'uses' => 'NoteController@dateList']);
        Route::any('list', ['as' => 'list', 'uses' => 'NoteController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'NoteController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'NoteController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'NoteController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'NoteController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'NoteController@delete_selected']);
    });
    Route::group(['prefix' => 'location', 'middleware' => 'auth', 'as' => 'location_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'LocationController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'LocationController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'LocationController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'LocationController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'LocationController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'LocationController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'LocationController@delete_selected']);
    });
    Route::group(['prefix' => 'driver_process_status', 'middleware' => 'auth', 'as' => 'driver_process_status_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'Driver_process_statusController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'Driver_process_statusController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'Driver_process_statusController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'Driver_process_statusController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'Driver_process_statusController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'Driver_process_statusController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'Driver_process_statusController@delete_selected']);
    });
    Route::group(['prefix' => 'vehicle_info', 'middleware' => 'auth', 'as' => 'vehicle_info_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'Vehicle_infoController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'Vehicle_infoController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'Vehicle_infoController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'Vehicle_infoController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'Vehicle_infoController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'Vehicle_infoController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'Vehicle_infoController@delete_selected']);
    });

    Route::group(['prefix' => 'passenger', 'middleware' => 'auth', 'as' => 'passenger_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'PassengerController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'PassengerController@index']);
        Route::any('add', ['as' => 'add', 'uses' => 'PassengerController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'PassengerController@form']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'PassengerController@updateStatus']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'PassengerController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'PassengerController@delete_selected']);
    });
    Route::group(['prefix' => 'account', 'middleware' => 'auth', 'as' => 'account_'], function () {
        Route::any('/', ['as' => 'list', 'uses' => 'BookingController@accountList']);
        Route::any('list', ['as' => 'list', 'uses' => 'BookingController@accountList']);
    });
    Route::group(['prefix' => 'booking', 'middleware' => 'auth', 'as' => 'booking_'], function () {
        Route::get('rider/{booking_id}', 'BookingController@driverAssigned');
        Route::any('/', ['as' => 'list', 'uses' => 'BookingController@index']);
        Route::any('list', ['as' => 'list', 'uses' => 'BookingController@index']);
        Route::any('supplier/{supplier_id}', ['as' => 'supplier_booking_list', 'uses' => 'BookingController@supplierBooking']);
        Route::any('confirm', ['as' => 'confirm', 'uses' => 'BookingController@confirm']);
        Route::any('pending', ['as' => 'pending', 'uses' => 'BookingController@pending']);
        Route::any('expired', ['as' => 'expired', 'uses' => 'BookingController@expired']);
        Route::any('expired_confirmed', ['as' => 'expired_confirmed', 'uses' => 'BookingController@expired_confirmed']);
        Route::any('cancel', ['as' => 'cancel', 'uses' => 'BookingController@cancel']);
        Route::any('supplier_assigned', ['as' => 'supplier_assigned', 'uses' => 'BookingController@supplier_assigned']);
        Route::any('supplier_unassigned', ['as' => 'supplier_unassigned', 'uses' => 'BookingController@supplier_unassigned']);
        Route::any('driver_assigned', ['as' => 'driver_assigned', 'uses' => 'BookingController@driver_assigned']);
        Route::any('driver_unassigned', ['as' => 'driver_unassigned', 'uses' => 'BookingController@driver_unassigned']);
        Route::any('driver_dispatch', ['as' => 'driver_dispatch', 'uses' => 'BookingController@driver_dispatch']);
        Route::any('on_the_way', ['as' => 'on_the_way', 'uses' => 'BookingController@on_the_way']);
        Route::any('on_location', ['as' => 'on_location', 'uses' => 'BookingController@on_location']);
        Route::any('meet', ['as' => 'meet', 'uses' => 'BookingController@meet']);
        Route::any('on_boarding', ['as' => 'on_boarding', 'uses' => 'BookingController@on_boarding']);
        Route::any('additional_stop', ['as' => 'additional_stop', 'uses' => 'BookingController@additional_stop']);
        Route::any('completed', ['as' => 'completed', 'uses' => 'BookingController@completed']);
        Route::any('not_invoice', ['as' => 'not_invoice', 'uses' => 'BookingController@not_invoice']);
        Route::any('invoiced', ['as' => 'invoiced', 'uses' => 'BookingController@invoiced']);
        Route::any('invoice/{booking_id?}', ['as' => 'invoice', 'uses' => 'BookingController@invoice']);
        Route::any('invoice-send/{booking_id?}', ['as' => 'invoice-send', 'uses' => 'BookingController@invoiceSend']);
        Route::any('payment_pending', ['as' => 'payment_pending', 'uses' => 'BookingController@payment_pending']);
        Route::any('payment_confirmed', ['as' => 'payment_confirmed', 'uses' => 'BookingController@payment_confirmed']);
        Route::any('extra_charge_request', ['as' => 'extra_charge_request', 'uses' => 'BookingController@extra_charge_request']);
        Route::any('add', ['as' => 'add', 'uses' => 'BookingController@form']);
        Route::any('edit/{id?}', ['as' => 'edit', 'uses' => 'BookingController@form']);
        // Route::any('update/{id?}', ['as' => 'update', 'uses' => 'BookingController@Update']);
        Route::any('update/{id?}', ['as' => 'update', 'uses' => 'BookingController@UpdateEmailDescription']);
        Route::any('admin_assign_to_supplier_update_data/{id?}', ['as' => 'admin_assign_to_supplier_update_data', 'uses' => 'BookingController@adminAssignToSupplierUpdate']);
        Route::any('admin_confirm_update/{id?}', ['as' => 'confirm_status', 'uses' => 'BookingController@adminConfirmStatusUpdate']);
        Route::any('show_driver_list', ['as' => 'show_driver_list', 'uses' => 'BookingController@show_driver_list']);
        Route::any('admin_assign_to_supplier_update/{id?}', ['as' => 'admin_assign_to_supplier_update', 'uses' => 'BookingController@adminAssignToSupplier']);
        Route::any('admin_assign_to_driver_update/{id?}', ['as' => 'admin_assign_to_driver_update', 'uses' => 'BookingController@adminAssignToDriver']);
        Route::any('supplier_assign_to_driver_update/{id?}', ['as' => 'supplier_assign_to_driver_update', 'uses' => 'BookingController@supplierAssignToDriver']);
        Route::any('driver_status_update_booking/{action_by}/{id?}/', ['as' => 'driver_status_update_booking', 'uses' => 'BookingController@driverStatusUpdateBooking']);
        Route::any('driver_status_update/{action_by}/{id?}/', ['as' => 'driver_status', 'uses' => 'BookingController@driverStatusUpdate']);
        Route::any('driver_status_update_email_data/{action_by}/{id?}/', ['as' => 'driver_status_update_email_data', 'uses' => 'BookingController@driverStatusUpdateEmailData']);
        Route::any('driver_status_update_by_driver', ['as' => 'driver_status_update_by_driver', 'uses' => 'BookingController@driverStatusUpdateByDriver']);
        Route::any('detail/{id?}', ['as' => 'detail', 'uses' => 'BookingController@detail']);
        Route::any('ajax_dditional_stop', ['as' => 'ajax_dditional_stop', 'uses' => 'BookingController@additionalStop']);
        Route::any('status_update', ['as' => 'ajax_status_update', 'uses' => 'BookingController@updateStatus']);
        Route::any('supplier_charge_amount_update', ['as' => 'ajax_supplier_charge_amount_update', 'uses' => 'BookingController@updateSupplierChargeAmount']);
        Route::any('driver_charge_amount_update', ['as' => 'ajax_driver_charge_amount_update', 'uses' => 'BookingController@updateDriverChargeAmount']);
        Route::any('admin_charge_amount_update', ['as' => 'ajax_admin_charge_amount_update', 'uses' => 'BookingController@updateAdminChargeAmount']);
        Route::any('admin_note_update', ['as' => 'ajax_admin_note_update', 'uses' => 'BookingController@updateAdminNote']);
        Route::any('payment_status_update', ['as' => 'ajax_payment_status_update', 'uses' => 'BookingController@paymentStatusUpdate']);
        Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'BookingController@delete']);
        Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'BookingController@delete_selected']);
        Route::any('show_vehicle_type_list', ['as' => 'show_vehicle_type_list', 'uses' => 'BookingController@show_vehicle_type_list']);
        Route::any('show_vehicle_list', ['as' => 'show_vehicle_list', 'uses' => 'BookingController@show_vehicle_list']);
        Route::any('show_vehicle_list_by_supplier', ['as' => 'show_vehicle_list_by_supplier', 'uses' => 'BookingController@show_vehicle_list_by_supplier']);
        Route::any('show_vehicle_list_by_driver', ['as' => 'show_vehicle_list_by_driver', 'uses' => 'BookingController@show_vehicle_list_by_driver']);
        Route::any('show_driver_available', ['as' => 'show_driver_available', 'uses' => 'BookingController@show_driver_available']);
        Route::any('show_vehicle_registration_no_available', ['as' => 'show_vehicle_registration_no_available', 'uses' => 'BookingController@show_vehicle_registration_no_available']);
        Route::any('show_vehicle_detail', ['as' => 'show_vehicle_detail', 'uses' => 'BookingController@show_vehicle_detail']);

        Route::any('invoice/{id?}', ['as' => 'invoice', 'uses' => 'BookingController@invoice']);

        Route::any('show_user', ['as' => 'show_user', 'uses' => 'BookingController@show_user']);
        Route::any('show_body_style_type', ['as' => 'show_body_style_type', 'uses' => 'BookingController@show_body_style_type']);
        Route::any('show_vehicle_type', ['as' => 'show_vehicle_type', 'uses' => 'BookingController@show_vehicle_type']);
        Route::any('vehicle_sel', ['as' => 'vehicle_sel', 'uses' => 'BookingController@vehicle_sel']);
        Route::any('location_sel', ['as' => 'location_sel', 'uses' => 'BookingController@location_sel']);
        Route::any('countrycode_sel', ['as' => 'countrycode_sel', 'uses' => 'BookingController@countrycode_sel']);
        Route::any('location_type_sel', ['as' => 'location_type_sel', 'uses' => 'BookingController@location_type_sel']);

        Route::any('ajax_add_location', ['as' => 'ajax_add_location', 'uses' => 'BookingController@ajax_add_location']);
        Route::any('delete_additional_location', ['as' => 'ajax_delete_additional_location', 'uses' => 'BookingController@deleteAdditionalLocation']);

        Route::group(['prefix' => 'location', 'middleware' => 'auth', 'as' => 'location_'], function () {
            Route::any('/{booking_id}', ['as' => 'list', 'uses' => 'Driver_locationController@index']);
            Route::any('list/{booking_id}', ['as' => 'list', 'uses' => 'Driver_locationController@index']);
            Route::any('delete', ['as' => 'ajax_delete_id', 'uses' => 'Driver_locationController@delete']);
            Route::any('delete_selected', ['as' => 'ajax_delete_selected_id', 'uses' => 'Driver_locationController@delete_selected']);
        });
        Route::any('driver_location_track/{booking_id}', ['as' => 'driver_location_track', 'uses' => 'BookingController@driver_location_track']);
    });
});

Route::get('/test-mail', function () {
    try {
        Mail::raw('This is a test email.', function ($message) {
            $message->to('jbharatrhodes@gmail.com')
                ->subject('Test Email');
        });
        return 'Email sent!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});


/////////// END FOR BACKEND SECTION PART //////////////////////
$systemFileInfo = \App\Libraries\Globallibrary::systemFileInfo();
foreach ($systemFileInfo as $val) {
    define($val->config_name, $val->features_image);
}
$systemInfo = \App\Libraries\Globallibrary::systemInfo();
foreach ($systemInfo as $val) {
    define($val->config_name, $val->config_value);
}

//$currencyInfo = app('App\Http\Controllers\CurrencyController')->getCurrencyInfo();
//define('CURRENCY_SYMBOL', $currencyInfo->symbol);
define('CC_EMAIL', 'confirmation@momentojp.com');

//$data =  Session::all();
//echo '<pre>';
//print_r($data);
//echo '</pre>';

//define('CURRENCY_SYMBOL', Session::get('currency'));
if (!defined('CURRENCY_SYMBOL')) {
    define("CURRENCY_SYMBOL", \App\Libraries\Globallibrary::setCurrentCurrency());
}
//define("CURRENCY_SYMBOL", \App\Libraries\Globallibrary::setCurrentCurrency());
//define("CURRENCY_VALUE", \App\Libraries\Globallibrary::setCurrentCurrencyValue());

// define("COMPANY_FAVICON", "favicon.ico");
