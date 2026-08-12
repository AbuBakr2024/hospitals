<?php
use App\Http\Controllers\Dashboard_Ray_Employee\InvoiceController;
use App\Models\Patient;
use Illuminate\Support\Facades\Route;
         use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


        /*
         |--------------------------------------------------------------------------
         | doctor Routes
         |--------------------------------------------------------------------------
         |
         */

        Route::group(
            [
                'prefix' => LaravelLocalization::setLocale(),
                'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
            ],
            function () {

            ######################### Dashboard ray_employee ##########################

            Route::get('/dashboard/ray_employee', function () {
                return view('Dashboard.dashboard_RayEmployee.dashboard');
            })->middleware(['auth:ray_employee'])->name('dashboard.ray_employee');


            ######################################################################


            Route::middleware(['auth:ray_employee'])->group(function () {



                  //############################# invoices route ##########################################
                  Route::get('invoice', [InvoiceController::class ,'index'])->name('invoices_ray_employee.index');
                  Route::get('invoices.edit/{id}',[InvoiceController::class ,'edit'])->name('invoices_ray_employee.edit');
                  Route::put('invoices.update/{id}',[InvoiceController::class ,'update'])->name('invoices_ray_employee.update');
                  Route::get('completed_invoice', [InvoiceController::class,'completed_invoices'])->name('ray_employee_completed_invoices');
                  Route::get('view_rays/{id}', [InvoiceController::class,'viewRays'])->name('view_rays');
                 //############################# end invoices route ######################################




            });



            }
        );



        require __DIR__ . '/auth.php';
