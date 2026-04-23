<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        $payments = Payment::with('order.user', 'order.menu')->latest()->paginate(10);
        $orders = Order::with('user', 'menu')->latest()->get();

        return view('payments.index', compact('payments', 'orders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount_given' => 'required|numeric|min:0',
        ]);

        $order = Order::findOrFail($validated['order_id']);
        $paidSoFar = $order->payments()->sum('amount_paid');
        $remainingBefore = max(0, $order->total_cost - $paidSoFar);
        $amountPaid = min($validated['amount_given'], $remainingBefore);
        $changeAmount = max(0, $validated['amount_given'] - $remainingBefore);
        $remainingBalance = max(0, $remainingBefore - $amountPaid);

        $status = match (true) {
            $remainingBalance == 0.0 => 'paid',
            $amountPaid > 0 => 'partial',
            default => 'unpaid',
        };

        Payment::create([
            'order_id' => $order->id,
            'amount_given' => $validated['amount_given'],
            'amount_paid' => $amountPaid,
            'remaining_balance' => $remainingBalance,
            'change_amount' => $changeAmount,
            'status' => $status,
        ]);

        return redirect()->route('payments.index')->with('status', 'Payment recorded successfully.');
    }

    public function show(Payment $payment): RedirectResponse
    {
        return redirect()->route('payments.edit', $payment);
    }

    public function edit(Payment $payment): View
    {
        $orders = Order::with('user', 'menu')->latest()->get();

        return view('payments.edit', compact('payment', 'orders'));
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount_given' => 'required|numeric|min:0',
            'status' => 'required|in:unpaid,partial,paid',
        ]);

        $order = Order::findOrFail($validated['order_id']);
        $previousPaid = Payment::where('order_id', $order->id)
            ->where('id', '!=', $payment->id)
            ->sum('amount_paid');
        $remainingBefore = max(0, $order->total_cost - $previousPaid);
        $amountPaid = min($validated['amount_given'], $remainingBefore);
        $changeAmount = max(0, $validated['amount_given'] - $remainingBefore);
        $remainingBalance = max(0, $remainingBefore - $amountPaid);

        $payment->update([
            'order_id' => $order->id,
            'amount_given' => $validated['amount_given'],
            'amount_paid' => $amountPaid,
            'remaining_balance' => $remainingBalance,
            'change_amount' => $changeAmount,
            'status' => $validated['status'],
        ]);

        return redirect()->route('payments.index')->with('status', 'Payment updated.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('status', 'Payment deleted.');
    }
}
