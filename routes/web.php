<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PaketJasaController;

Route::get('/', function () {
    return redirect()->route('admin.paket-jasa.index');
});

Route::resource('admin/paket-jasa', PaketJasaController::class)
    ->names('admin.paket-jasa');
