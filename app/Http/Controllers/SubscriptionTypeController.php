<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionType;
use App\Http\Requests\StoreSubscriptionTypeRequest;
use App\Http\Requests\UpdateSubscriptionTypeRequest;
use Illuminate\Http\Request;

class SubscriptionTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subscriptionTypes = SubscriptionType::all();
        return view('admin.subscription_types.index', compact('subscriptionTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.subscription_types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
        ]);

        SubscriptionType::create($validated);

        return redirect()->route('admin.subscription-types.index')
            ->with('success', 'Subscription type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SubscriptionType $subscriptionType)
    {
        return view('admin.subscription_types.show', compact('subscriptionType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SubscriptionType $subscriptionType)
    {
        return view('admin.subscription_types.edit', compact('subscriptionType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SubscriptionType $subscriptionType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
        ]);

        $subscriptionType->update($validated);

        return redirect()->route('admin.subscription-types.index')
            ->with('success', 'Subscription type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SubscriptionType $subscriptionType)
    {
        // Check if the subscription type has any related subscriptions
        if ($subscriptionType->subscriptions()->count() > 0) {
            return redirect()->route('admin.subscription-types.index')
                ->with('error', 'Cannot delete subscription type that has active subscriptions.');
        }

        $subscriptionType->delete();

        return redirect()->route('admin.subscription-types.index')
            ->with('success', 'Subscription type deleted successfully.');
    }
}