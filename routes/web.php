<?php

use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InvitationController::class, 'show'])->name('invitation.show');
Route::get('/admin/undangan/{token}', [InvitationController::class, 'edit'])->name('invitation.editor');
Route::post('/admin/undangan/{token}', [InvitationController::class, 'update'])->name('invitation.editor.update');
Route::post('/admin/undangan/{token}/musik/hapus', [InvitationController::class, 'deleteMusic'])->name('invitation.editor.music.delete');
Route::post('/admin/undangan/{token}/foto/hapus', [InvitationController::class, 'deletePhoto'])->name('invitation.editor.photo.delete');

Route::get('/template/{template}', [InvitationController::class, 'showByTemplate'])->name('invitation.template.show');
Route::get('/template/{template}/admin/undangan/{token}', [InvitationController::class, 'editByTemplate'])->name('invitation.template.editor');
Route::post('/template/{template}/admin/undangan/{token}', [InvitationController::class, 'updateByTemplate'])->name('invitation.template.editor.update');
Route::post('/template/{template}/admin/undangan/{token}/musik/hapus', [InvitationController::class, 'deleteMusicByTemplate'])->name('invitation.template.editor.music.delete');
Route::post('/template/{template}/admin/undangan/{token}/foto/hapus', [InvitationController::class, 'deletePhotoByTemplate'])->name('invitation.template.editor.photo.delete');
