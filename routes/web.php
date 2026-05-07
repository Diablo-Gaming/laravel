<?php

use App\Http\Controllers\CreateBlogController;
use App\Http\Controllers\EditBlogController;
use App\Http\Controllers\ListBlogController;

Route::get('/', [ListBlogController::class, 'index'])->name('blogs.index');

Route::get('/create', [CreateBlogController::class, 'create'])->name('blogs.create');

Route::post('/store', [CreateBlogController::class, 'store'])->name('blogs.store');

Route::get('/edit/{id}', [EditBlogController::class, 'edit'])->name('blogs.edit');

Route::put('/update/{id}', [EditBlogController::class, 'update'])->name('blogs.update');

Route::delete('/delete/{id}', [ListBlogController::class, 'destroy'])->name('blogs.delete');
