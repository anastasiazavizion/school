<?php
namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Payment;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;


class PaymentController extends Controller
{
    public function createIntent(Request $request)
    {
        $validated = $request->validate([
            'packageId' => ['required', 'integer', 'exists:packages,id'],
        ]);

        $package = Package::find($validated['packageId']);
        $amount = $package->price * 100;

        Stripe::setApiKey(config('services.stripe.secret'));

        $payment = Payment::create([
            'user_id'=>$request->user()->id,
            'package_id'=>$validated['packageId'],
            'amount'=>$amount,
            'lessons_added'=>$package->lessons_count,
            'status'=>'pending',
            'payment_id'=>''
        ]);

        $paymentIntent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'eur',

            // Payment Element will determine the payment method
            'automatic_payment_methods' => [
                'enabled' => true,
            ],

            'metadata'=>[
                'payment_id'=>$payment->id
            ]
        ]);

        $payment->update([
            'payment_id'=>$paymentIntent->id
        ]);

        return response()->json([
            'clientSecret' => $paymentIntent->client_secret,
        ]);
    }
}