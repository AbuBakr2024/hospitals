<?php

namespace App\Repository\Finance;

use App\interfaces\Finance\ReceiptRepositoryinterface;
use App\Models\FundAccount;
use App\Models\Patient;
use App\Models\PatientAccount;
use App\Models\ReceiptAccount;
use Illuminate\Support\Facades\DB;

class  ReceiptRepository implements ReceiptRepositoryinterface
{



    public function index() {

        $receipts =  ReceiptAccount::all();
        return view('Dashboard.Receipt.index',compact('receipts'));
    }

    public function create() {
        $Patients= Patient::all();
        return view('dashboard.Receipt.add',compact('Patients'));
    }

    public function show($id)
    {
        $receipt = ReceiptAccount::findorfail($id);
        return view('Dashboard.Receipt.print',compact('receipt'));
    }


    public function store($request) {
// علشان يكون عارف انى هخزن فى اكتر من جدول
        DB::beginTransaction();
        try{


       $receipt_Account=new ReceiptAccount();

       $receipt_Account->date=date('y-m-d');

       $receipt_Account->patient_id=$request->patient_id;

       $receipt_Account->amount=$request->Debit;

       $receipt_Account->description=$request->description;

       $receipt_Account->save();

       $fund_accounts=new FundAccount();

       $fund_accounts->date=date('y-m-d');

       $fund_accounts->receipt_id=$receipt_Account->id;

       $fund_accounts->Debit=$request->Debit;

       $fund_accounts->credit=0.00;

       $fund_accounts->save();

       $patient_accounts=new PatientAccount();

       $patient_accounts->date=date('y-m-d');

       $patient_accounts->patient_id=$request->patient_id;

       $patient_accounts->receipt_id=$receipt_Account->id;

       $patient_accounts->Debit=0.00;

       $patient_accounts->credit=$request->Debit;

       $patient_accounts->save();

            DB::commit();
            session()->flash('add');
            return redirect()->route('Receipt.index');
        }

        catch(\Exception $e){
           // if exit error delete data that you insert
           DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }

    public function edit($id) {

        $receipt_accounts=ReceiptAccount::findorfail($id);

        $Patients= Patient::all();

        return view('Dashboard.Receipt.edit',compact('receipt_accounts','Patients'));


    }

    public function update($request) {

// علشان يكون عارف انى هخزن فى اكتر من جدول
        DB::beginTransaction();
        try{


       $receipt_Account=ReceiptAccount::findorfail($request->id);

       $receipt_Account->date=date('y-m-d');

       $receipt_Account->patient_id=$request->patient_id;

       $receipt_Account->amount=$request->Debit;

       $receipt_Account->description=$request->description;

       $receipt_Account->save();

       $fund_accounts=FundAccount::where('receipt_id',$request->id)->first();

       $fund_accounts->date=date('y-m-d');

       $fund_accounts->receipt_id=$receipt_Account->id;

       $fund_accounts->Debit=$request->Debit;

       $fund_accounts->credit=0.00;

       $fund_accounts->save();

       $patient_accounts= PatientAccount::where('receipt_id',$request->id)->first();

       $patient_accounts->date=date('y-m-d');

       $patient_accounts->patient_id=$request->patient_id;

       $patient_accounts->receipt_id=$receipt_Account->id;

       $patient_accounts->Debit=0.00;

       $patient_accounts->credit=$request->Debit;

       $patient_accounts->save();

            DB::commit();
            session()->flash('edit');
            return redirect()->route('Receipt.index');
        }

        catch(\Exception $e){
           // if exit error delete data that you insert
           DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }


    }

    public function destroy($request) {

       try{
             ReceiptAccount::destroy($request->id);
             session()->flash('delete');
             return redirect()->route('Receipt.index');
         }

         catch(\Exception $e){
            // if exit error delete data that you insert
            DB::rollback();
             return redirect()->back()->withErrors(['error' => $e->getMessage()]);
         }

    }




}
