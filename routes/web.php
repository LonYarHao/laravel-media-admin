<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TrendPostController;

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

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    //admin
    Route::get('dashboard',[ProfileController::class,'index'])->name('dashboard');
    Route::post('admin/update',[ProfileController::class,'updateAdminAccount'])->name('admin#Update');
    Route::get('admin/changePassword',[ProfileController::class,'directChangePassword'])->name('admin#DirectChangePassword');
    Route::post('admin/changeNewPassword',[ProfileController::class,'changeNewPassword'])->name('admin#ChangeNewPassword');

    //admin list
    Route::get('admin/list',[ListController::class,'index'])->name('admin#List');
    Route::get('admin/delete/{id}',[ListController::class,'deleteAccount'])->name('admin#DeleteAccount');
    Route::post('admin/listSearch',[ListController::class,'listSearch'])->name('admin#ListSearch');

    //category
    Route::get('category',[CategoryController::class,'index'])->name('admin#Category');
    Route::post('category/create',[CategoryController::class,'categoryCreate'])->name('admin#CategoryCreate');
    Route::get('category/delete/{id}',[CategoryController::class,'deleteCategory'])->name('admin#DeleteCategory');
    Route::post('category/search',[CategoryController::class,'categorySearch'])->name('admin#CategorySearch');
    Route::get('category/editPage/{id}',[CategoryController::class,'categoryEditPage'])->name('admin#CategoryEditPage');
    Route::post('category/update/{id}',[CategoryController::class,'categoryUpdate'])->name('admin#CategoryUpdate');

    //post
    Route::get('post',[PostController::class,'index'])->name('admin#Post');
    Route::post('post/create',[PostController::class,'createPost'])->name('admin#CreatePost');
    Route::get('post/delete/{id}',[PostController::class,'deletePost'])->name('admin#DeletePost');
    Route::get('post/editPage/{id}',[PostController::class,'postEditPage'])->name('admin#postEditPage');
    Route::post('post/update/{id}',[PostController::class,'postUpdate'])->name('admin#PostUpdate');

    //trend Post
    Route::get('trendPost',[TrendPostController::class,'index'])->name('admin#TrendPost');
    Route::get('trendPost/details/{id}',[TrendPostController::class,'trendPostDetails'])->name('admin#TrendPostDetails');
});

