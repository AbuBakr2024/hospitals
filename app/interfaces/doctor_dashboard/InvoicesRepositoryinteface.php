<?php

namespace App\interfaces\doctor_dashboard;


interface InvoicesRepositoryinteface{

  // Get Invoices Doctor
  public function index();

  // Get reviewInvoices Doctor
  public function reviewInvoices();

  // Get completedInvoices Doctor
  public function completedInvoices();

  public function show($id);

  public function showLaboratorie($id);

}
