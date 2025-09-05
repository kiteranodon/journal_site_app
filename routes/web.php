<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
});

//論文の一覧表示
Volt::route('/articles', 'articles/index')->name('articles.index');

//各論文の詳細表示
Volt::route('/articles/{article}', 'articles/show')->name('articles.show');
