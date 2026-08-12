<?php

namespace App\Repository\doctor_dashboard;

use App\interfaces\doctor_dashboard\InvoicesRepositoryinteface;
use App\Models\Invoice;
use App\Models\Laboratorie;
use App\Models\Ray;
use Illuminate\Support\Facades\Auth;

class InvoicesRepository implements InvoicesRepositoryinteface
{
    // قائمة الكشوفات تحت الاجراء
public function index()
{
    $invoices = Invoice::where('doctor_id', Auth::user()->id)->where('invoice_status', 1)->get();
    return view('Dashboard.Doctor.invoices.index',compact('invoices'));
}

   // قائمة المراجعات
   public function reviewInvoices()
   {
       $invoices = Invoice::where('doctor_id', Auth::user()->id)->where('invoice_status', 2)->get();
       return view('Dashboard.Doctor.invoices.review_invoices', compact('invoices'));
   }

   // قائمة الفواتير المكتملة
   public function completedInvoices()

   {
       $invoices = Invoice::where('doctor_id', Auth::user()->id)->where('invoice_status', 3)->get();
       return view('Dashboard.Doctor.invoices.completed_invoices', compact('invoices'));
   }


   public function show($id){

    $rays=Ray::findorFail($id);
// علشان مفيش دكتور يشوف اشعات المرضى بتاعه الدكتور التانى

    if($rays->doctor_id != auth()->user()->id ){

         abort(404);
    }

    return view('Dashboard.Doctor.invoices.view_rays', compact('rays'));

   }


   public function showLaboratorie($id)
   {
       $laboratories = Laboratorie::findorFail($id);
       if($laboratories->doctor_id !=auth()->user()->id){
           abort(404);
       }
       return view('Dashboard.Doctor.invoices.view_laboratories', compact('laboratories'));
   }
}

