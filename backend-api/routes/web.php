<?php

use Illuminate\Support\Facades\Route;
use App\Models\Newsletter;

Route::get('/preview-newsletter/{id}', function ($id) {
    $newsletter = Newsletter::findOrFail($id);
    return $newsletter->newsletter_html;
});

Route::get('/', function () {
    return view('welcome');
});
