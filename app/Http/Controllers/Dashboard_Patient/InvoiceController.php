<?php

namespace App\Http\Controllers\Dashboard_Patient;

use App\Http\Controllers\Controller;
use App\Interfaces\Dashboard_Patient\patientRepositoryInterface;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{

    private $Patient;

    public function __construct(patientRepositoryInterface $Patient)
    {
        $this->Patient = $Patient;
    }


    public function invoices()
    {
       return $this->Patient->invoices();
    }

    public function laboratories()
    {
       return $this->Patient->laboratories();
    }
    public function rays()
    {
       return $this->Patient->rays();
    }

    public function viewLaboratories($id){
        return $this->Patient->viewLaboratories($id);

    }
    public function viewRays($id){
        return $this->Patient->viewRays($id);

    }

    public function payments(){

        return $this->Patient->payments();

    }

}
