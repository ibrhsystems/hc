<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Admin;
use App\Http\Controllers\Admin\Auth;
use App\Http\Controllers\Home;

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

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', [Home::class,'index']);
Route::get('/about', [Home::class,'about']);
Route::get('/ourservices', [Home::class,'ourservices']);
Route::get('/careservices', [Home::class,'careservices']);
Route::get('/staffingsolution', [Home::class,'staffingsolution']);
Route::get('/review', [Home::class,'review']);
Route::get('/career', [Home::class,'career']);
Route::get('/contact', [Home::class,'contact']);
Route::get('/open-roles', [Home::class,'open_roles']);
Route::get('/resource', [Home::class,'resource']);
Route::get('/search', [Home::class,'search']);
Route::get('/download-resource-file/{id}/{any}', [Home::class,'download_resource_file']);
Route::match(['get','post'],'/home/save_contact_us', [Home::class,'save_contact_us']);
Route::match(['get','post'],'/home/save_subscriber', [Home::class,'save_subscriber']);
Route::match(['get','post'],'/home/save_enquiry', [Home::class,'save_enquiry']);
Route::get('/test-mail', [Home::class,'test_mail']);

Route::get('/404', function(){
    return view('error_404');
});

Route::middleware(['Authcheck'])->group(function () {
/*************************Admin Controllers************************ */
    Route::get(ADMIN.'-dashboard', [Admin::class,'index']);
    Route::match(['get','post'], ADMIN.'-settings', [Admin::class,'settings']);
    Route::match(['get','post'], ADMIN.'-home-content', [Admin::class,'home_content']);
    Route::match(['get','post'], ADMIN.'-site-content', [Admin::class,'site_content']);
    Route::match(['get','post'], ADMIN.'-enquiry-form/{id}', [Admin::class,'enquiry_form']);

    Route::get(ADMIN.'-careers', [Admin::class,'careers']);
    Route::match(['get','post'], ADMIN.'-add-career', [Admin::class,'add_edit_career']);
    Route::match(['get','post'], ADMIN.'-edit-career/{id}', [Admin::class,'add_edit_career']);

    Route::get(ADMIN.'-resource', [Admin::class,'resource']);
    Route::match(['get','post'], ADMIN.'-add-resource', [Admin::class,'add_edit_resource']);
    Route::match(['get','post'], ADMIN.'-edit-resource/{id}', [Admin::class,'add_edit_resource']);

    Route::get(ADMIN.'-cms', [Admin::class,'cms']);
    Route::match(['get','post'], ADMIN.'-add-cms', [Admin::class,'add_edit_cms']);
    Route::match(['get','post'], ADMIN.'-edit-cms/{id}', [Admin::class,'add_edit_cms']);

    Route::get(ADMIN.'-banner', [Admin::class,'banner']);
    Route::match(['get','post'], ADMIN.'-add-banner', [Admin::class,'add_edit_banner']);
    Route::match(['get','post'], ADMIN.'-edit-banner/{id}', [Admin::class,'add_edit_banner']);

    Route::match(['get','post'], ADMIN.'-contact_us', [Admin::class,'contact_us']);
    Route::match(['get','post'], ADMIN.'-subscriber', [Admin::class,'subscriber']);
    Route::match(['get','post'], ADMIN.'-popup-enquiry', [Admin::class,'popup_enquiry']);

    /*Route::get(ADMIN.'-blogs', [Admin::class,'blogs']);
    Route::match(['get','post'], ADMIN.'-add-blog', [Admin::class,'add_edit_blog']);
    Route::match(['get','post'], ADMIN.'-edit-blog/{id}', [Admin::class,'add_edit_blog']);*/

    Route::match(['get','post'], ADMIN.'-care-solution', [Admin::class,'care_solution']);
    Route::match(['get','post'], ADMIN.'-care-service', [Admin::class,'care_service']);
    Route::match(['get','post'], ADMIN.'-staff-solution', [Admin::class,'staff_solution']);
    Route::match(['get','post'], ADMIN.'-our-professional', [Admin::class,'our_professional']);
    Route::match(['get','post'], ADMIN.'-staffsol-property', [Admin::class,'staffsol_property']);
    Route::match(['get','post'], ADMIN.'-add-staffsol-property', [Admin::class,'add_edit_staffsolproperty']);
    Route::match(['get','post'], ADMIN.'-edit-staffsol-property/{id}', [Admin::class,'add_edit_staffsolproperty']);
    Route::match(['get','post'], ADMIN.'-add-service', [Admin::class,'add_edit_service']);
    Route::match(['get','post'], ADMIN.'-edit-service/{id}', [Admin::class,'add_edit_service']);

    Route::get(ADMIN.'-other-service', [Admin::class,'other_service']);
    Route::match(['get','post'], ADMIN.'-add-other-serv', [Admin::class,'add_edit_other_service']);
    Route::match(['get','post'], ADMIN.'-edit-other-serv/{id}', [Admin::class,'add_edit_other_service']);

    Route::get(ADMIN.'-success-stories', [Admin::class,'success_stories']);
    Route::match(['get','post'], ADMIN.'-add-success-stories', [Admin::class,'add_edit_success_stories']);
    Route::match(['get','post'], ADMIN.'-edit-success-stories/{id}', [Admin::class,'add_edit_success_stories']);
    
    Route::match(['get','post'], ADMIN.'-deleteRecord/{id}', [Admin::class,'deleteRecord']);
    Route::match(['get','post'], 'admin/remove_image/{id}', [Admin::class,'remove_image']);
    /*************************Auth Controllers************************* */
    Route::get(ADMIN.'-logout', [Auth::class,'logout']);
    Route::match(['get','post'], ADMIN.'-profile', [Auth::class,'edit_profile']);

});

Route::middleware(['Alreadyloggedcheck'])->group(function () {
    Route::match(['get','post'], '/'.ADMIN, [Auth::class,'login']);
    // Route::match(['get','post'], '/login', 'Auth@login');
});
Route::match(['get','post'], '/{any}', [Home::class,'any_fun']);