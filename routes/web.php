<?php

use App\Livewire\BlogDetail;
use App\Livewire\ShowBlog;
use App\Livewire\ShowContactPage;
use App\Livewire\ShowFaqPage;
use App\Livewire\ShowHome;
use App\Livewire\ShowPage;
use App\Livewire\ShowService;
use App\Livewire\ShowServicePage;
use App\Livewire\ShowTeamPage;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/',ShowHome::class)->name('home');
Route::get('/services',ShowServicePage::class)->name('servicesPage');
Route::get('/service/{id}',ShowService::class)->name('servicePage');
Route::get('/teams',ShowTeamPage::class)->name('teamPage');
Route::get('/blogs',ShowBlog::class)->name('blogPage');
Route::get('/blogs/{id}',BlogDetail::class)->name('blogDetail');
Route::get('/faqs',ShowFaqPage::class)->name('faqs');
Route::get('/pages/{id}',ShowPage::class)->name('page');
Route::get('/contacts',ShowContactPage::class)->name('contact');
