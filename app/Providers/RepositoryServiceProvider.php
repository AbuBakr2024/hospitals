<?php

namespace App\Providers;

use App\interfaces\Ambulances\AmbulanceRepositoryInterface;
use App\Interfaces\Dashboard_Laboratorie_Employee\InvoicesRepositoryInterface;
use App\Interfaces\Dashboard_Patient\patientRepositoryInterface as Dashboard_PatientPatientRepositoryInterface;
use App\Interfaces\doctor_dashboard\DiagnosisRepositoryInterface;
use App\interfaces\doctor_dashboard\InvoicesRepositoryinteface;
use App\Interfaces\doctor_dashboard\LaboratoriesRepositoryInterface;
use App\Interfaces\doctor_dashboard\RaysRepositoryInterface;
use App\interfaces\Sections\SectionRepositoryinteface;
use App\interfaces\Doctors\DoctorsRepositoryinteface;
use App\interfaces\Finance\PaymentRepositoryinterface;
use App\interfaces\Finance\ReceiptRepositoryinterface;
use App\interfaces\insurances\InsuranceRepositoryinterface;
use App\Interfaces\LaboratorieEmployee\LaboratorieEmployeeRepositoryInterface;
use App\interfaces\Patients\PatientRepositoryInterface;
use App\interfaces\Services\SingleServiceRepositoryinteface;
use App\Repository\Ambulancs\AmbulanceRepository;

use App\Repository\doctor_dashboard\DiagnosisRepository;
use App\Repository\doctor_dashboard\InvoicesRepository;
use App\Repository\doctor_dashboard\LaboratoriesRepository;
use App\Repository\doctor_dashboard\RaysRepository;
use App\Repository\Sections\SectionRepository;
use App\Repository\Doctors\DoctorsRepository;
use App\Repository\Finance\PaymentRepository;
use App\Repository\Finance\ReceiptRepository;
use App\Repository\insurances\InsuranceRepository;
use App\Repository\Patients\PatientRepository;
use App\Repository\Services\SingleServiceRepository;
use Illuminate\Support\ServiceProvider;
use App\Interfaces\RayEmployee\RayEmployeeRepositoryInterface;
use App\Repository\Dashboard_Laboratorie_Employee\InvoicesRepository as Dashboard_Laboratorie_EmployeeInvoicesRepository;
use App\Repository\Dashboard_Patient\patientRepository as Dashboard_PatientPatientRepository;
use App\Repository\LaboratorieEmployee\LaboratorieEmployeeRepository;
use App\Repository\RayEmployee\RayEmployeeRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // admin
        $this->app->bind(SectionRepositoryinteface::class, SectionRepository::class);
        $this->app->bind(DoctorsRepositoryinteface::class, DoctorsRepository::class);
        $this->app->bind(SingleServiceRepositoryinteface::class, SingleServiceRepository::class);
        $this->app->bind(InsuranceRepositoryinterface::class, InsuranceRepository::class);
        $this->app->bind(AmbulanceRepositoryInterface::class, AmbulanceRepository::class);
        $this->app->bind(PatientRepositoryInterface::class, PatientRepository::class);
        $this->app->bind(ReceiptRepositoryinterface::class, ReceiptRepository::class);
        $this->app->bind(PaymentRepositoryinterface::class, PaymentRepository::class);
        $this->app->bind(RayEmployeeRepositoryInterface::class, RayEmployeeRepository::class);

        $this->app->bind(LaboratorieEmployeeRepositoryInterface::class, LaboratorieEmployeeRepository::class);


        // doctor
        $this->app->bind(InvoicesRepositoryinteface::class, InvoicesRepository::class);
        $this->app->bind(DiagnosisRepositoryInterface::class, DiagnosisRepository::class);
        $this->app->bind(RaysRepositoryInterface::class, RaysRepository::class);
        $this->app->bind(LaboratoriesRepositoryInterface::class, LaboratoriesRepository::class);

        //Dashboard_Ray_Employee
        $this->app->bind('App\Interfaces\Dashboard_Ray_Employee\InvoicesRepositoryInterface',
            'App\Repository\Dashboard_Ray_Employee\InvoicesRepository');

        //Dashboard_LaboratorieEmployee
        $this->app->bind(InvoicesRepositoryInterface::class,Dashboard_Laboratorie_EmployeeInvoicesRepository::class);

         //Dashboard_Patient

         $this->app->bind(Dashboard_PatientPatientRepositoryInterface::class,Dashboard_PatientPatientRepository::class);


    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
