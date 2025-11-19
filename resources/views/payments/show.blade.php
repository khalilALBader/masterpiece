@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>{{ __('Payment Details') }}</span>
                    <a href="{{ route('payments.index') }}" class="btn btn-sm btn-secondary">Back to Payments</a>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-muted">Payment Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th scope="row" class="ps-0">ID:</th>
                                    <td>{{ $payment->id }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="ps-0">Amount:</th>
                                    <td>{{ $payment->amount }} {{ $payment->currency }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="ps-0">Status:</th>
                                    <td>
                                        <span class="badge bg-{{ $payment->status == 'completed' ? 'success' : ($payment->status == 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" class="ps-0">Payment Method:</th>
                                    <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-muted">Transaction Details</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th scope="row" class="ps-0">Transaction ID:</th>
                                    <td>{{ $payment->transaction_id ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="ps-0">Payment Date:</th>
                                    <td>{{ $payment->paid_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="ps-0">Created:</th>
                                    <td>{{ $payment->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="ps-0">Updated:</th>
                                    <td>{{ $payment->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($payment->status == 'pending')
                        <div class="alert alert-warning">
                            <h5 class="alert-heading">Pending Payment</h5>
                            <p>This payment is still being processed. Please check back later for updates.</p>
                        </div>
                    @elseif($payment->status == 'completed')
                        <div class="alert alert-success">
                            <h5 class="alert-heading">Payment Completed</h5>
                            <p>This payment has been successfully processed.</p>
                        </div>
                    @elseif($payment->status == 'failed')
                        <div class="alert alert-danger">
                            <h5 class="alert-heading">Payment Failed</h5>
                            <p>This payment was not successful. Please contact support if you need assistance.</p>
                        </div>
                    @endif

                    @if($payment->status == 'pending')
                        <div class="d-flex gap-2">
                            <form action="{{ route('payments.update', $payment->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="completed">
                                <button type="submit" class="btn btn-success">Mark as Completed</button>
                            </form>

                            <form action="{{ route('payments.update', $payment->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="failed">
                                <button type="submit" class="btn btn-danger">Mark as Failed</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection