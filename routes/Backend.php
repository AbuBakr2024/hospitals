     <?php

use App\Http\Controllers\Auth\AdminController;
use App\Http\Controllers\Dashboard\AmbulancesController;
use App\Http\Controllers\Dashboard\appointments\AppointmentController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\SectionController;
use App\Http\Controllers\Dashboard\DoctorsController;
use App\Http\Controllers\Dashboard\InsurancesController;
use App\Http\Controllers\Dashboard\LaboratorieEmployeeController;
use App\Http\Controllers\Dashboard\PatientsController;
use App\Http\Controllers\Dashboard\PaymentAccountController;
use App\Http\Controllers\Dashboard\RayEmployeeController;
use App\Http\Controllers\Dashboard\ReceiptAccountController;
use App\Http\Controllers\Dashboard\SingleServiceController;
use App\Http\Controllers\DoctorsController as ControllersDoctorsController;
use App\Http\Controllers\ProfileController;
use App\Models\Admins;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;


         /*
         |--------------------------------------------------------------------------
         | Backend Routes
         |--------------------------------------------------------------------------


         |علشان تضيف صفحه الروت بتاعه الدكتور بتوح فى provider->routeserverprovider and add it ........


         | Here is where you can register web routes for your application. These
         | routes are loaded by the RouteServiceProvider and all of them will
         | be assigned to the "web" middleware group. Make something great!
         |
         */
         Route::group(
         [
         'prefix' => LaravelLocalization::setLocale(),
         'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
         ], function(){


         ######################### Dashboard user ##########################

         Route::get('/dashboard/user', function () {
            return view('dashboard.user.dashboard');
         })->middleware(['auth', 'verified'])->name('dashboard.user');


         ######################### Dashboard admin ##########################

         Route::get('/dashboard/admin', function () {
            return view('dashboard.admin.dashboard');
         })->middleware(['auth:admins', 'verified'])->name('dashboard.admin');


         Route::middleware(['auth:admins'])->group(function(){

         ######################### sections routes ##########################

         Route::get('index' , [SectionController::class,'index'])->name('section.index');

         Route::post('store' , [SectionController::class,'store'])->name('section.store');

         Route::patch('update/{id}' , [SectionController::class,'update'])->name('section.update');

         Route::get('show/{id}' , [SectionController::class,'show'])->name('section.show');

         Route::delete('destroy/{id}' , [SectionController::class,'destroy'])->name('section.destroy');

         ######################### Doctors routes ##########################

         Route::get('index/doctor' , [DoctorsController::class,'index'])->name('doctor.index');

         Route::get('create/doctor' , [DoctorsController::class,'create'])->name('doctor.create');

         Route::post('store/doctor' , [DoctorsController::class,'store'])->name('doctor.store');

         Route::delete('destroy_doctor/{id}' , [DoctorsController::class,'destroy'])->name('doctor.destroy');

         Route::get('edit/{id}' , [DoctorsController::class,'edit'])->name('doctor.edit');

         Route::patch('updatedoctor/{id}' , [DoctorsController::class,'update'])->name('Doctors.update');

         Route::post('updatepassword' , [DoctorsController::class,'update_password'])->name('doctor.updatepassword');

         Route::post('updatestatus' , [DoctorsController::class,'update_status'])->name('doctor.updatestatus');

         ######################### Services routes ##########################

         Route::get('indexService' , [SingleServiceController::class,'index'])->name('service.index');
         Route::post('storeService' , [SingleServiceController::class,'store'])->name('service.store');
         Route::patch('updateService/{id}' , [SingleServiceController::class,'update'])->name('service.update');
         Route::delete('destroyService/{id}' , [SingleServiceController::class,'destroy'])->name('service.destroy');

         //############################# GroupServices route livewire ##########################################

         Route::view('Add_GroupServices','livewire.GroupServices.include_create')->name('Add_GroupServices');

         ######################### insurances routes ##########################

         Route::get('indexinsurance' , [InsurancesController::class,'index'])->name('insurance.index');
         Route::post('storeinsurance' , [InsurancesController::class,'store'])->name('insurance.store');
         Route::put('updateinsurance/{id}' , [InsurancesController::class,'update'])->name('insurance.update');
         Route::delete('destroyinsurance/{id}' , [InsurancesController::class,'destroy'])->name('insurance.destroy');
         Route::get('createinsurance' , [InsurancesController::class,'create'])->name('insurance.create');
         Route::get('editinsurance/{id}' , [InsurancesController::class,'edit'])->name('insurance.edit');


         ######################### Ambulances routes ##########################

         Route::get('indexambulances' , [AmbulancesController::class,'index'])->name('ambulance.index');
         Route::post('storeambulances' , [AmbulancesController::class,'store'])->name('ambulance.store');
         Route::put('updateambulances/{id}' , [AmbulancesController::class,'update'])->name('ambulance.update');
         Route::delete('destroyambulances/{id}' , [AmbulancesController::class,'destroy'])->name('ambulance.destroy');
         Route::get('createambulances' , [AmbulancesController::class,'create'])->name('ambulance.create');
         Route::get('editambulances/{id}' , [AmbulancesController::class,'edit'])->name('ambulance.edit');

         ######################### patient routes ##########################

         Route::get('indexpatient' , [PatientsController::class,'index'])->name('patient.index');
         Route::get('showpatient/{id}' , [PatientsController::class,'show'])->name('patient.show');
         Route::post('storepatient' , [PatientsController::class,'store'])->name('patient.store');
         Route::put('updatepatient/{id}' , [PatientsController::class,'update'])->name('patient.update');
         Route::delete('destroypatient/{id}' , [PatientsController::class,'destroy'])->name('patient.destroy');
         Route::get('createpatient' , [PatientsController::class,'create'])->name('patient.create');
         Route::get('editpatient/{id}' , [PatientsController::class,'edit'])->name('patient.edit');


         ######################### Receipt routes ##########################

         Route::get('indexReceipt' , [ReceiptAccountController::class,'index'])->name('Receipt.index');
         Route::post('storeReceipt' , [ReceiptAccountController::class,'store'])->name('Receipt.store');
         Route::PATCH('updateReceipt/{id}' , [ReceiptAccountController::class,'update'])->name('Receipt.update');
         Route::delete('destroyReceipt/{id}' , [ReceiptAccountController::class,'destroy'])->name('Receipt.destroy');
         Route::get('createReceipt' , [ReceiptAccountController::class,'create'])->name('Receipt.create');
         Route::get('editReceipt/{id}' , [ReceiptAccountController::class,'edit'])->name('Receipt.edit');
         Route::get('showReceipt/{id}' , [PaymentAccountController::class,'show'])->name('Receipt.show');


         ######################### Payment routes ##########################

         Route::get('indexPayment' , [PaymentAccountController::class,'index'])->name('Payment.index');
         Route::post('storePayment' , [PaymentAccountController::class,'store'])->name('Payment.store');
         Route::PATCH('updatePayment/{id}' , [PaymentAccountController::class,'update'])->name('Payment.update');
         Route::delete('destroyPayment/{id}' , [PaymentAccountController::class,'destroy'])->name('Payment.destroy');
         Route::get('createPayment' , [PaymentAccountController::class,'create'])->name('Payment.create');
         Route::get('editPayment/{id}' , [PaymentAccountController::class,'edit'])->name('Payment.edit');
         Route::get('showPayment/{id}' , [PaymentAccountController::class,'show'])->name('Payment.show');

        //############################# single invoices route livewirw ##########################################

         Route::view('single_invoices','livewire.single_invoices.index')->name('single_invoices');
         Route::view('print_single_invoices','livewire.single_invoices.print')->name('Print_single_invoices');

        //############################# group invoices route livewirw ##########################################

        Route::view('group_invoices','livewire.group_invoices.index')->name('group_invoices');

        Route::view('group_Print_single_invoices','livewire.group_invoices.print')->name('group_Print_single_invoices');

        //############################# RayEmployee route ##########################################

        Route::resource('ray_employee', RayEmployeeController::class);

        //############################# end RayEmployee route ######################################

           //############################# LaboratorieEmployee route ##########################################مواظفين المختبر

           Route::resource('laboratorie_employee', LaboratorieEmployeeController::class);

           //############################# end LaboratorieEmployee route ######################################


           //############################# Appointment route ##########################################مواظفين المختبر

          Route::get('appointments',[AppointmentController::class,'index'])->name('appointments.index');
          Route::put('appointments/approval/{id}',[AppointmentController::class,'approval'])->name('appointments.approval');
          Route::get('appointments/approval',[AppointmentController::class,'index2'])->name('appointments.index2');
          Route::get('appointments/approval/ended',[AppointmentController::class,'index3'])->name('appointments.index3');
          Route::delete('appointments/destroy/{id}',[AppointmentController::class,'destroy'])->name('appointments.destroy');
          //############################# end Appointment route ######################################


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

          require __DIR__.'/auth.php';



