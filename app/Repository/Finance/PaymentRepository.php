<?php

namespace App\Repository\Finance;

use App\interfaces\Finance\PaymentRepositoryinterface;
use App\Models\FundAccount;
use App\Models\Patient;
use App\Models\PatientAccount;
use App\Models\PaymentAccount;
use App\Models\ReceiptAccount;
use Illuminate\Support\Facades\DB;

class  PaymentRepository implements PaymentRepositoryinterface
{



    public function index() {
        $payments =  PaymentAccount::all();
        return view('Dashboard.Payment.index',compact('payments'));
    }

    public function create() {
        $Patients= Patient::all();
        return view('dashboard.Payment.add',compact('Patients'));
    }

    public function show($id)
    {
        $payment_account = PaymentAccount::findorfail($id);
        return view('Dashboard.Payment.print',compact('payment_account'));
    }

    public function store($request) {
// علشان يكون عارف انى هخزن فى اكتر من جدول
        DB::beginTransaction();
        try{


       $payment_Account=new PaymentAccount();

       $payment_Account->date=date('y-m-d');

       $payment_Account->patient_id=$request->patient_id;

       $payment_Account->amount=$request->credit;

       $payment_Account->description=$request->description;

       $payment_Account->save();

       $fund_accounts=new FundAccount();

       $fund_accounts->date=date('y-m-d');

       $fund_accounts->payment_id=$payment_Account->id;

       $fund_accounts->Debit=0.0;

       $fund_accounts->credit=$request->credit;

       $fund_accounts->save();

       $patient_accounts=new PatientAccount();

       $patient_accounts->date=date('y-m-d');

       $patient_accounts->patient_id=$request->patient_id;

       $patient_accounts->payment_id=$payment_Account->id;

       $patient_accounts->Debit=$request->credit;

       $patient_accounts->credit=0.0;

       $patient_accounts->save();

            DB::commit();
            session()->flash('add');
            return redirect()->route('Payment.index');
        }

        catch(\Exception $e){
           // if exit error delete data that you insert
           DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }

    }

    public function edit($id) {

        $payment_accounts=PaymentAccount::findorfail($id);

        $Patients= Patient::all();

        return view('Dashboard.Payment.edit',compact('payment_accounts','Patients'));


    }

    public function update($request) {

// علشان يكون عارف انى هخزن فى اكتر من جدول
        DB::beginTransaction();
        try{


       $payment_accounts=PaymentAccount::findorfail($request->id);

       $payment_accounts->date=date('y-m-d');

       $payment_accounts->patient_id=$request->patient_id;

       $payment_accounts->amount=$request->credit;

       $payment_accounts->description=$request->description;

       $payment_accounts->save();

       $fund_accounts=FundAccount::where('receipt_id',$request->id)->first();

       $fund_accounts->date=date('y-m-d');

       $fund_accounts->payment_id=$payment_accounts->id;

       $fund_accounts->Debit=0.0;

       $fund_accounts->credit=$request->credit;

       $fund_accounts->save();

       $patient_accounts= PatientAccount::where('receipt_id',$request->id)->first();

       $patient_accounts->date=date('y-m-d');

       $patient_accounts->patient_id=$request->patient_id;

       $patient_accounts->payment_id=$payment_accounts->id;

       $patient_accounts->Debit=$request->credit;

       $patient_accounts->credit=0.0;

       $patient_accounts->save();

            DB::commit();
            session()->flash('edit');
            return redirect()->route('Payment.index');
        }

        catch(\Exception $e){
           // if exit error delete data that you insert
           DB::rollback();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }


    }

    public function destroy($request) {

       try{
        PaymentAccount::destroy($request->id);
             session()->flash('delete');
             return redirect()->route('Payment.index');
         }

         catch(\Exception $e){
            // if exit error delete data that you insert
            DB::rollback();
             return redirect()->back()->withErrors(['error' => $e->getMessage()]);
         }

    }




}
