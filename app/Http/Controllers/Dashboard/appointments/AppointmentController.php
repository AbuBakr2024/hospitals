<?php

namespace App\Http\Controllers\Dashboard\appointments;

use App\Http\Controllers\Controller;
use App\Mail\AppointmentConfirmation;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Twilio\Rest\Client;

class AppointmentController extends Controller
{
    public function index(){

        $appointments = Appointment::where('type','غير مؤكد')->get();
        return view('Dashboard.appointments.index',compact('appointments'));
    }

    public function index2(){

        $appointments = Appointment::where('type','مؤكد')->get();
        return view('Dashboard.appointments.index2',compact('appointments'));
    }
    public function index3(){

        $appointments = Appointment::where('type','منتهي')->get();
        return view('Dashboard.appointments.index3',compact('appointments'));
    }

    public function approval(Request $request,$id){
        
        $appointment = Appointment::findorFail($id);
        $appointment->update([
            'type'=>'مؤكد',
            'appointment'=>$request->appointment
        ]);
        // send email
        Mail::to($appointment->email)->send(new AppointmentConfirmation($appointment->name,$appointment->appointment));

        // send massage mobile

        $sid    = env('TWILIO_ACCOUNT_SID');
        $token  = env('TWILIO_AUTH_TOKEN');
        $from   = env('TWILIO_PHONE_NUMBER');
        $to     = $appointment->phone;  
        $message = "عزيزي المريض" . " " . $appointment->name . " " . "تم حجز موعدك بتاريخ " . $appointment->appointment;

        $twilio = new Client($sid, $token);

        // إرسال الرسالة
        $twilio->messages->create($to, [
            'from' => $from,
            'body' => $message
        ]);
        session()->flash('add');
        return back();
    }

    public function destroy($id)
    {
        Appointment::destroy($id);
        session()->flash('delete');
        return back();
    }

}
