<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use DateTime;
use Illuminate\Http\Request;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {

    logger('test new2='. now());

        $payload = $request->getContent();

        $signature = $request->header('Stripe-Signature');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $signature,
                config('services.stripe.webhook_secret')
            );
        } catch (\UnexpectedValueException $e) {
            return response()->json([
                'error' => 'Invalid payload'
            ], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response()->json([
                'error' => 'Invalid signature'
            ], 400);
        }

        switch ($event->type) {

            case 'payment_intent.succeeded':

                logger('hook test new');

                $paymentIntent = $event->data->object;

                $paymentId = $paymentIntent->metadata->payment_id ?? null;

                                logger('payemntId='.$paymentId);


                if ($paymentId) {
                    // Example:
                    Payment::where('id', $paymentId)
                    ->where('payment_id', $paymentIntent->id)
                        ->update(['status' => 'completed']);
                }
        

                break;

            case 'payment_intent.payment_failed':

                $paymentIntent = $event->data->object;
                $paymentId = $paymentIntent->metadata->payment_id ?? null;


 Payment::where('id', $paymentId)
                     ->where('payment_id', $paymentIntent->id)
                        ->update(['status' => 'failed']);
                    
                break;
        }

        return response()->json([
            'received' => true
        ]);
    }
}