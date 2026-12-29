<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contacts/confirm', [ContactController::class, 'confirm'])->name('contact.confirm');
Route::post('/contacts', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contacts/thanks', [ContactController::class, 'thanks'])->name('contact.thanks');

Route::get('/admin', [AdminController::class, 'index'])
    ->middleware('auth') // ログイン済みかどうか
    ->name('admin.index');

Route::middleware('auth')->group(function () {
    // タグ追加・編集・更新（認証必須）
    Route::post('/admin/tags', [TagController::class, 'store'])->name('admin.tags.store');
    Route::get('/admin/tags/{tag}/edit', [TagController::class, 'edit'])->name('admin.tags.edit');
    Route::put('/admin/tags/{tag}', [TagController::class, 'update'])->name('admin.tags.update');

    // 指定されたお問い合わせの詳細表示（認証必須）
    Route::get('/admin/{contact}', [AdminController::class, 'show'])->name('admin.show');
});