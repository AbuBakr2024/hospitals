<?php

namespace App\Interfaces\Dashboard_Patient;

interface patientRepositoryInterface
{
    public function invoices();
    public function laboratories();
    public function rays();
    public function viewLaboratories($id);
    public function viewRays($id);
    public function payments();
}
