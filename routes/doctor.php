     <?php

use App\Http\Controllers\Dashboard_Doctor\DiagnosticController;
use App\Http\Controllers\Dashboard_Doctor\LaboratorieController;
use App\Http\Controllers\Dashboard_Doctor\PatientDetails;
use App\Http\Controllers\Dashboard_Doctor\RayController;
use App\Http\Controllers\doctor\InvoiseController;
use App\Livewire\Chat\Createchat;
use App\Livewire\Chat\Main;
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

            ######################### Dashboard doctor ##########################

            Route::get('/dashboard/doctor', function () {
                    return view('dashboard.doctor.dashboard');
            })->middleware(['auth:doctor', 'verified'])->name('dashboard.doctor');

            ######################################################################


            Route::middleware(['auth:doctor'])->group(function () {

              ######################### invoices routes ##########################

              Route::get('invoices.index',[InvoiseController::class ,'index'])->name('invoices.index');
              Route::get('invoices.review',[InvoiseController::class ,'completedInvoices'])->name('completedInvoices');
              Route::get('invoices.complet',[InvoiseController::class ,'reviewInvoices'])->name('reviewInvoices');
              Route::get('invoices.edit/{id}',[InvoiseController::class ,'edit'])->name('invoices.edit');
              Route::get('invoices.show/{id}',[InvoiseController::class ,'show'])->name('invoices.show');

              ######################### diagnotic routes ########################## التشخيص


              Route::post('diagnotic.store',[DiagnosticController::class ,'store'])->name('Diagnostics.store');
              Route::get('diagnotic.show/{id}',[DiagnosticController::class ,'show'])->name('Diagnostics.show');
              Route::post('addreview',[DiagnosticController::class ,'addReview'])->name('add_review');

               ######################### ray routes ##########################الاشعه


               Route::post('ray.store',[RayController::class ,'store'])->name('rays.store');
               Route::put('ray.update/{id}',[RayController::class ,'update'])->name('rays.update');
               Route::DELETE('ray.destroy/{id}',[RayController::class ,'destroy'])->name('rays.destroy');

               #############################patient#################################
               Route::get('patient.index/{id}',[PatientDetails::class ,'index'])->name('patient.details');

               ############################# Laboratories route  المختبرات##########################################

               Route::resource('Laboratories', LaboratorieController::class);
               Route::get('show_laboratorie/{id}', [InvoiseController::class,'showLaboratorie'])->name('show.laboratorie');


              ############################# end Laboratories route ######################################


                //############################# chat route ##########################################


                Route::get('list/patients',Createchat::class)->name('list.patients');
                Route::get('chat/patients',Main::class)->name('chat.patients');


               //############################# end chat route ######################################

            });



            }
        );



        require __DIR__ . '/auth.php';
