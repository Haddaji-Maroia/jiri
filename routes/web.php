<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.admin.onboarding.onboarding');
})->name('onboarding');

Route::middleware('auth')->group(function (){
    Route::get('/dashboard', function () {
        return view('pages.admin.home.dashboard');
    })->name('dashboard');


    Route::get('/jiri', function () {
        return view('pages.admin.jiris.jiri');
    })->name('jiri.index');

    Route::get('/jiri/create', function () {
        return view('pages.admin.jiris.create-jiri');
    })->name('jiri.create');

    Route::get('/jiri/create', function () {
        return view('pages.admin.jiris.create-jiri');
    })->name('jiri.create');

    Route::get('/account', function (){
        return view('pages.admin.profile.profile');
    })->name('account');


    //routes Livewire
    Route::livewire('/jiri', 'pages::admin.jiris.index')->name('jiri.index');
    Route::livewire('/contacts', 'pages::admin.contacts.index')->name('contacts');
    Route::livewire('/projects', 'pages::admin.projects.index')->name('projects');

});

