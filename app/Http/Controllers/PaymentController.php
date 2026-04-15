<?php

namespace App\Http\Controllers;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\order;
class PaymentController extends Controller
{
   
    // Record payment and update status
    public function process($order_id)
    {
        $order = Order::find($order_id);

        // 1. Record payment transaction
        $payment = new Payment();
        $payment->order_id = $order->id;
        $payment->amount_paid = $order->total_amount;
        $payment->save();

        // 2. Update payment status (Paid)
        $order->status = 'Paid';
        $order->save();

        return redirect('/payments/history')->with('success', 'Payment Recorded!');
    }

    // Display payment history
    public function history()
    {
        // Get payments with related order and rice details
        $history = Payment::with('order.rice')->get();
        return view('payments.history', ['payments' => $history]);
    }
}
