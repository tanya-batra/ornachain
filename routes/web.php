<?php

use App\Http\Controllers\Admin\GeneratorController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\WebsiteUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Home\HomeController;
use Illuminate\Support\Facades\Route;

// ---------- PUBLIC ROUTES ----------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'Login'])->name('login.post');

// ---------- PROTECTED ROUTES ----------

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth:admin']], function () {

    Route::group(['namespace' => 'Banner', 'prefix' => 'banner', 'as' => 'banner.'], function () {
        $controller = \App\Http\Controllers\Admin\BannerController::class;
        Route::get('/', [$controller, 'index'])->name('index')->middleware('check.permission:banner,view');
        Route::get('/add', [$controller, 'create'])->name('add')->middleware('check.permission:banner,create');
        Route::post('/add', [$controller, 'store'])->name('add')->middleware('check.permission:banner,create');
        Route::get('/edit/{id}', [$controller, 'edit'])->name('edit')->middleware('check.permission:banner,edit');
        Route::post('/update', [$controller, 'update'])->name('update')->middleware('check.permission:banner,edit');
        Route::get('/status/{id}/{active}', [$controller, 'changeStatus'])->name('status')->middleware('check.permission:banner,edit');
        Route::get('/delete/{id}', [$controller, 'delete'])->name('delete')->middleware('check.permission:banner,delete');
    });







    Route::group(['namespace' => 'Product', 'prefix' => 'product', 'as' => 'product.'], function () {
        $controller = \App\Http\Controllers\Admin\ProductController::class;
        Route::get('/', [$controller, 'index'])->name('index')->middleware('check.permission:product,view');
        Route::get('/add', [$controller, 'create'])->name('add')->middleware('check.permission:product,create');
        Route::post('/add', [$controller, 'store'])->name('add')->middleware('check.permission:product,create');
        Route::get('/edit/{id}', [$controller, 'edit'])->name('edit')->middleware('check.permission:product,edit');
        Route::post('/update', [$controller, 'update'])->name('update')->middleware('check.permission:product,edit');
        Route::get('/status/{id}/{active}', [$controller, 'changeStatus'])->name('status')->middleware('check.permission:product,edit');
        Route::get('/delete/{id}', [$controller, 'delete'])->name('delete')->middleware('check.permission:product,delete');
    });

     Route::group(['prefix' => 'order', 'as' => 'order.'], function () {
        Route::get('/', [OrderController::class, 'index'])->name('index')->middleware('check.permission:order,view');
    });
    Route::group(['prefix' => 'websiteuser', 'as' => 'websiteuser.'], function () {
        Route::get('/', [WebsiteUserController::class, 'index'])->name('index')->middleware('check.permission:websiteUser,view');
    });


    Route::group(['namespace' => 'Master', 'prefix' => 'master', 'as' => 'master.'], function () {

        Route::group(['namespace' => 'SubSubCategory', 'prefix' => 'subsubcategory', 'as' => 'subsubcategory.'], function () {
            $controller = \App\Http\Controllers\Admin\master\SubSubCategoryController::class;
            Route::get('/', [$controller, 'index'])->name('index')->middleware('check.permission:subsubcategory,view');
            Route::get('/add', [$controller, 'create'])->name('add')->middleware('check.permission:subsubcategory,create');
            Route::post('/add', [$controller, 'store'])->name('add')->middleware('check.permission:subsubcategory,create');
            Route::get('/edit/{id}', [$controller, 'edit'])->name('edit')->middleware('check.permission:subsubcategory,edit');
            Route::post('/update', [$controller, 'update'])->name('update')->middleware('check.permission:subsubcategory,edit');
            Route::get('/status/{id}/{active}', [$controller, 'changeStatus'])->name('status')->middleware('check.permission:subsubcategory,edit');
            Route::get('/delete/{id}', [$controller, 'delete'])->name('delete')->middleware('check.permission:subsubcategory,delete');
            Route::post('/getsubcategory', [$controller, 'getsubcategory'])->name('getsubcategory')->middleware('check.permission:subcategory,view');
            Route::post('getsubsubcategory', [$controller, 'getsubsubcategory'])->name('getsubsubcategory')->middleware('check.permission:subcategory,view');
        });




        Route::group(['namespace' => 'SubCategory', 'prefix' => 'subcategory', 'as' => 'subcategory.'], function () {
            $controller = \App\Http\Controllers\Admin\master\SubCategoryController::class;
            Route::get('/', [$controller, 'index'])->name('index')->middleware('check.permission:subcategory,view');
            Route::get('/add', [$controller, 'create'])->name('add')->middleware('check.permission:subcategory,create');
            Route::post('/add', [$controller, 'store'])->name('add')->middleware('check.permission:subcategory,create');
            Route::get('/edit/{id}', [$controller, 'edit'])->name('edit')->middleware('check.permission:subcategory,edit');
            Route::post('/update', [$controller, 'update'])->name('update')->middleware('check.permission:subcategory,edit');
            Route::get('/status/{id}/{active}', [$controller, 'changeStatus'])->name('status')->middleware('check.permission:subcategory,edit');
            Route::get('/delete/{id}', [$controller, 'delete'])->name('delete')->middleware('check.permission:subcategory,delete');
        });


        Route::group(['namespace' => 'Category', 'prefix' => 'category', 'as' => 'category.'], function () {
            $controller = \App\Http\Controllers\Admin\master\CategoryController::class;
            Route::get('/', [$controller, 'index'])->name('index')->middleware('check.permission:category,view');
            Route::get('/add', [$controller, 'create'])->name('add')->middleware('check.permission:category,create');
            Route::post('/add', [$controller, 'store'])->name('add')->middleware('check.permission:category,create');
            Route::get('/edit/{id}', [$controller, 'edit'])->name('edit')->middleware('check.permission:category,edit');
            Route::post('/update', [$controller, 'update'])->name('update')->middleware('check.permission:category,edit');
            Route::get('/status/{id}/{active}', [$controller, 'changeStatus'])->name('status')->middleware('check.permission:category,edit');
            Route::get('/delete/{id}', [$controller, 'delete'])->name('delete')->middleware('check.permission:category,delete');
        });

        Route::group(['namespace' => 'Size', 'prefix' => 'size', 'as' => 'size.'], function () {
            $controller = \App\Http\Controllers\Admin\master\SizeController::class;
            Route::get('/', [$controller, 'index'])->name('index')->middleware('check.permission:size,view');
            Route::get('/add', [$controller, 'create'])->name('add')->middleware('check.permission:size,create');
            Route::post('/add', [$controller, 'store'])->name('add')->middleware('check.permission:size,create');
            Route::get('/edit/{id}', [$controller, 'edit'])->name('edit')->middleware('check.permission:size,edit');
            Route::post('/update', [$controller, 'update'])->name('update')->middleware('check.permission:size,edit');
            Route::get('/status/{id}/{active}', [$controller, 'changeStatus'])->name('status')->middleware('check.permission:size,edit');
            Route::get('/delete/{id}', [$controller, 'delete'])->name('delete')->middleware('check.permission:size,delete');
        });

        Route::group(['namespace' => 'Color', 'prefix' => 'color', 'as' => 'color.'], function () {
            $controller = \App\Http\Controllers\Admin\master\ColorController::class;
            Route::get('/', [$controller, 'index'])->name('index')->middleware('check.permission:color,view');
            Route::get('/add', [$controller, 'create'])->name('add')->middleware('check.permission:color,create');
            Route::post('/add', [$controller, 'store'])->name('add')->middleware('check.permission:color,create');
            Route::get('/edit/{id}', [$controller, 'edit'])->name('edit')->middleware('check.permission:color,edit');
            Route::post('/update', [$controller, 'update'])->name('update')->middleware('check.permission:color,edit');
            Route::get('/status/{id}/{active}', [$controller, 'changeStatus'])->name('status')->middleware('check.permission:color,edit');
            Route::get('/delete/{id}', [$controller, 'delete'])->name('delete')->middleware('check.permission:color,delete');
        });
    });


    Route::group(['prefix' => 'generator', 'as' => 'generator.'], function () {
        Route::get('/', [GeneratorController::class, 'index'])->name('index');
        Route::post('/generate', [GeneratorController::class, 'generate'])->name('generate');
    });

    Route::get('/dashboard', [HomeController::class, 'Dashboard'])->name('dashboard');
    Route::get('/myprofile', [HomeController::class, 'myprofile'])->name('myprofile');
    Route::get('/account_settings', [HomeController::class, 'account_settings'])->name('account_settings');
    Route::post('/profile_update', [HomeController::class, 'profile_update'])->name('profile_update');
    Route::get('/change_password', [HomeController::class, 'change_password'])->name('change_password');
    Route::post('/update_password', [HomeController::class, 'update_password'])->name('update_password');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::group(['namespace' => 'Role', 'prefix' => 'role', 'as' => 'role.'], function () {
        $controller = \App\Http\Controllers\Admin\Role\RoleController::class;
        Route::get('/', [$controller, 'index'])->name('index')->middleware('check.permission:roles,view');
        Route::get('/add', [$controller, 'create'])->name('add')->middleware('check.permission:roles,create');
        Route::post('/add', [$controller, 'store'])->name('add')->middleware('check.permission:roles,create');
        Route::get('/edit/{id}', [$controller, 'edit'])->name('edit')->middleware('check.permission:roles,edit');
        Route::get('/permission/{id}', [$controller, 'permission'])->name('permission')->middleware('check.permission:permissions,view');
        Route::post('/permission/save', [$controller, 'permissionSave'])->name('permission.save')->middleware('check.permission:permissions,view');
        Route::post('/update', [$controller, 'update'])->name('update')->middleware('check.permission:roles,edit');
        Route::get('/delete/{id}', [$controller, 'delete'])->name('delete')->middleware('check.permission:roles,delete');
    });
    Route::group(['namespace' => 'Admin User', 'prefix' => 'admin_user', 'as' => 'admin_user.'], function () {
        $controller = \App\Http\Controllers\Admin\AdminController::class;
        Route::get('/', [$controller, 'index'])->name('index')->middleware('check.permission:adminusers,view');
        Route::get('/add', [$controller, 'create'])->name('add')->middleware('check.permission:adminusers,create');
        Route::post('/add', [$controller, 'store'])->name('add')->middleware('check.permission:adminusers,create');
        Route::get('/edit/{id}', [$controller, 'edit'])->name('edit')->middleware('check.permission:adminusers,edit');
        Route::post('/update', [$controller, 'update'])->name('update')->middleware('check.permission:adminusers,edit');
        Route::get('/delete/{id}', [$controller, 'delete'])->name('delete')->middleware('check.permission:adminusers,delete');
    });
});

// ---------- WEBSITE ROUTES ----------
