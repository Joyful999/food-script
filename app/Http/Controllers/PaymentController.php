<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // Step 1: Show the payment page
    public function showPaymentPage()
    {
        return view('user.meal-planner');
    }

    // Step 2: Initialize payment
    public function initialize(Request $request)
    {
        $amount = 144091 * 100; // Paystack expects kobo
        $email = Auth::user()->email;

        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->post(env('PAYSTACK_PAYMENT_URL') . '/transaction/initialize', [
                'email' => $email,
                'amount' => $amount,
                'callback_url' => route('paystack.callback'),
            ]);

        $result = $response->json();

        if (isset($result['data']['authorization_url'])) {
            return redirect($result['data']['authorization_url']);
        } else {
            return back()->with('error', 'Unable to initiate payment. Please try again.');
        }
    }

    // Step 3: Verify payment callback
    public function callback(Request $request)
    {
        $reference = $request->query('reference');

        $response = Http::withToken(env('PAYSTACK_SECRET_KEY'))
            ->get(env('PAYSTACK_PAYMENT_URL') . '/transaction/verify/' . $reference);

        $result = $response->json();

        if (isset($result['data']['status']) && $result['data']['status'] === 'success') {
           $user = Auth::user();
           $user->pro_access_expires_at = now()->addMonth(); // 30 days from now
           $user->save();

            return redirect()->route('user.meal-planner')->with('success', 'Payment successful! Pro access granted for 1 month.');
        }

        return redirect()->route('pro-features')->with('error', 'Payment verification failed.');
    }
}
