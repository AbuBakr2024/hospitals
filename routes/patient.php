<?php

use App\Http\Controllers\Dashboard_Patient\InvoiceController;
use App\Livewire\Chat\Createchat;
use App\Livewire\Chat\Main;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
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

            ######################### Dashboard laboratorie_employee ##########################

            Route::get('/dashboard/patient', function () {
                return view('Dashboard.dashboard_patient.dashboard');
            })->middleware(['auth:patient'])->name('dashboard.patient');


            ######################################################################


            Route::middleware(['auth:patient'])->group(function () {


                //############################# invoices route ##########################################
                     Route::get('invoices', [InvoiceController::class,'invoices'])->name('invoices.patient');
                     Route::get('laboratories', [InvoiceController::class,'laboratories'])->name('laboratories.patient');
                     Route::get('rays', [InvoiceController::class,'rays'])->name('rays.patient');

                     Route::get('view_laboratories/{id}', [InvoiceController::class,'viewLaboratories'])->name('laboratories.view');
                     Route::get('view_rays/{id}', [InvoiceController::class,'viewRays'])->name('rays.view');
                     Route::get('payments', [InvoiceController::class,'payments'])->name('payments.patient');

               //############################# end invoices route ######################################




                //############################# chat route ##########################################


                Route::get('list/doctors',Createchat::class)->name('list.doctors');
                // Route::get('chat/doctors',Main::class)->name('chat.doctors');

                Route::view('chat/doctors','livewire.chat.rootchat')->name('chat.doctors');



               //############################# end chat route ######################################

            });

            });




      //######################################################################

         // لما تكون مستخدم الترجمه [livewire] دى لازم تحطها لما تستخدم ال

         Route::group(['prefix' => LaravelLocalization::setLocale()], function ()
         {
         Livewire::setUpdateRoute(function ($handle) {
             return Route::post('/livewire/update', $handle);
         });
        });

         //###########################################################################



        require __DIR__ . '/auth.php';
