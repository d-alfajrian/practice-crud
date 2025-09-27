<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;
use App\Models\Company;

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
            $companies = Company::latest()->paginate(20);

        // Pass the companies to the view and include the current page in the URL
        return view('companies.index', compact('companies'))->with(request()->input('page'));
});

Route::resource('companies', CompanyController::class);
Route::resource('products', ProductController::class);