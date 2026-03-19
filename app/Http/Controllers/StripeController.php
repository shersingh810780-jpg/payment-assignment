<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Payment;
use Razorpay\Api\Api;

class StripeController extends Controller
{

    public function pay($id)
    {
        $payment = Payment::find($id);

        if (!$payment) {
            return back()->with('error', 'Payment not found');
        }

        if ($payment->amount < 50) {
            return back()->with('error', 'Minimum payment amount is ₹50');
        }

        try {

            Stripe::setApiKey(env('STRIPE_SECRET'));

            $session = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'inr',
                        'product_data' => [
                            'name' => 'Payment ID '.$payment->id,
                        ],
                        'unit_amount' => $payment->amount * 100,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',

                'success_url' => url('/success/'.$payment->id),
                'cancel_url' => url('/cancel/'.$payment->id),
            ]);

            return redirect($session->url);

        } catch (\Stripe\Exception\ApiConnectionException $e) {
            return back()->with('error', 'Network issue! Please check your internet.');

        } catch (\Stripe\Exception\InvalidRequestException $e) {
            return back()->with('error', 'Payment error: '.$e->getMessage());

        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong!');
        }
    }


    // Razorpay

    public function razorpayPay($id)
    {
        $payment = Payment::find($id);

        if(!$payment){
          return back()->with('error','Payment Not found');
        }

        if($payment->amount < 1){
            return back()->with('error', 'Minimum payment amount is ₹1');
        }
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $order = $api->order->create([
            'receipt'=>'order_'.$payment->id,
            'amount' => $payment->amount * 100,
            'currency' => 'INR'
        ]);
        return view('razorpay',compact('order','payment'));
    }






    // Separate function

    public function success($id)
    {
        $payment = Payment::find($id);
        $payment->status = 'success';
        $payment->save();

        return view('success', compact('payment'));
    }

    // Separate function

    public function cancel($id)
    {
        $payment = Payment::find($id);

        $payment->status = 'failed';
        $payment->save();

        return view('paymentCancel');
    }




    //Razorpay Separate function

    
    public function razorpaySuccess($id)
    {
        $payment = Payment::find($id);
        $payment->status = 'success';
        $payment->save();

        return view('success', compact('payment'));
    }

    public function razorpayCancel($id)
    {
        $payment = Payment::find($id);
        $payment->status = 'failed';
        $payment->save();

        return view('paymentCancel');
    }
}