<?php

// app/Http/Controllers/PaymentController.php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the payments.
     *
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $payments = Payment::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
            
        if (request()->wantsJson()) {
            return response()->json(['payments' => $payments]);
        }

        return redirect()->route('home')->with('status', 'Payments loaded successfully!');
    }

    /**
     * Show the form for creating a new payment.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create()
    {
        return view('payments.create');
    }

    /**
     * Store a newly created payment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Contracts\View\View
     */
    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'payment_method' => 'required|string',
            'transaction_id' => 'nullable|string',
        ]);

        $payment = Payment::create([
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'currency' => $request->currency ?? 'USD',
            'payment_method' => $request->payment_method,
            'status' => 'pending',
            'transaction_id' => $request->transaction_id,
            'paid_at' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Payment recorded', 'payment' => $payment]);
        }

        return redirect()->route('payments.show', $payment->id)
            ->with('status', 'Payment has been recorded successfully!');
    }

    /**
     * Display the specified payment.
     *
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function show(Payment $payment)
    {
        // Make sure users can only see their own payments
        if ($payment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('payments.show', compact('payment'));
    }

    /**
     * Update the specified payment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Payment  $payment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Payment $payment)
    {
        // Make sure users can only update their own payments
        if ($payment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'status' => 'required|string|in:pending,completed,failed',
        ]);

        $payment->update([
            'status' => $request->status,
        ]);

        return redirect()->route('payments.show', $payment->id)
            ->with('status', 'Payment status has been updated successfully!');
    }
}