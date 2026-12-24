<?php
 
use Illuminate\Support\Facades\Route;

Route::middleware(["throttle:third-party:pages:web"])->group(function () {

 
});