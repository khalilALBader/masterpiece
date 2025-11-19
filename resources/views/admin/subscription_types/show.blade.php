@extends('layouts.admin.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2>Subscription Type Details</h2>
                        <div>
                            <a href="{{ route('admin.subscription-types.edit', $subscriptionType) }}" class="btn btn-warning">Edit</a>
                            <a href="{{ route('admin.subscription-types.index') }}" class="btn btn-secondary">Back to List</a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th style="width: 30%">ID</th>
                                    <td>{{ $subscriptionType->id }}</td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $subscriptionType->name }}</td>
                                </tr>
                                <tr>
                                    <th>Price</th>
                                    <td>${{ number_format($subscriptionType->price, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Duration</th>
                                    <td>{{ $subscriptionType->duration_days }} days</td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $subscriptionType->created_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Updated At</th>
                                    <td>{{ $subscriptionType->updated_at->format('Y-m-d H:i:s') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <h3>Active Subscriptions</h3>
                        @if($subscriptionType->subscriptions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>User</th>
                                            <th>Start Date</th>
                                            <th>End Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($subscriptionType->subscriptions as $subscription)
                                            <tr>
                                                <td>{{ $subscription->id }}</td>
                                                <td>{{ $subscription->user->name ?? 'N/A' }}</td>
                                                <td>{{ $subscription->start_date->format('Y-m-d') }}</td>
                                                <td>{{ $subscription->end_date->format('Y-m-d') }}</td>
                                                <td>
                                                    @if($subscription->is_active)
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-danger">Inactive</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p>No active subscriptions for this subscription type.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection