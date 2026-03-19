<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;


class PaymentController extends Controller
{

public function paymentForm()
{
return view('payment');
}

 public function create(Request $request)
   {

    $payment = Payment::create([

    'user_id' => auth()->id(),

    'amount' => $request->amount,

    'currency' => $request->currency,

    'gateway' => $request->gateway,

    'status' => 'pending'

    ]);

    // redirect based on gateway
    if($request->gateway == 'stripe'){
    return redirect('/stripe/'.$payment->id);
    }
    
    if($request->gateway == 'razorpay'){
    return redirect('/razorpay-pay/'.$payment->id);
    }

}

 public function webhook(Request $request)
 {
  $event = $request->all();

   if($event['type'] == 'checkout.session.completed'){
     $session = $event['data']['object'];

     $payment = Payment::where('transaction_id', $session['id'])->first();

     if($payment){
      $payment->status = 'success';
      $payment->save();
     }

   }
   return response()->json(['status' => 'success']);

 }

public function dashboard(Request $request)
{
    $query = Payment::where('user_id', auth()->id());

    //  Search
    if($request->search){
        $query->where('id','like','%'.$request->search.'%');
    }

    // Filter
    if($request->gateway){
        $query->where('gateway', $request->gateway);
    }

    // IMPORTANT: yahi change hai
    $payments = $query->latest()->paginate(5);

    //  Stats (user wise)
    $total = Payment::where('user_id', auth()->id())->sum('amount');

    $success = Payment::where('user_id', auth()->id())
                ->where('status', 'success')
                ->count();

    $failed = Payment::where('user_id', auth()->id())
                ->where('status', 'failed')
                ->count();

    return view('dashboard', compact('payments','total','success','failed'));
}


}