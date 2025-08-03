<?php

namespace Modules\SubscriptionModule\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SubscriptionModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('subscriptionmodule::index');
    }
    public function list()
    {
        $subscriptions = \Modules\SubscriptionModule\Entities\Subscription::all();
        return view('subscriptionmodule::list', compact('subscriptions'));
    }
    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('subscriptionmodule::create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
    
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'status' => 'required|in:active,inactive',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        \Modules\SubscriptionModule\Entities\Subscription::create($data);

        return redirect()->route('subscriptionmodule.list')->with('success', 'Subscription created successfully.');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('subscriptionmodule::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $plan = \Modules\SubscriptionModule\Entities\Subscription::findOrFail($id);
        return view('subscriptionmodule::edit', compact('plan'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'status' => 'required|in:active,inactive',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $subscription = \Modules\SubscriptionModule\Entities\Subscription::findOrFail($id);
        $subscription->update($data);

        return redirect()->route('subscriptionmodule.list')->with('success', 'Subscription updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $subscription = \Modules\SubscriptionModule\Entities\Subscription::findOrFail($id);
        $subscription->delete();

        return redirect()->route('subscriptionmodule.list')->with('success', 'Subscription deleted successfully.');
    }
    public function apilist(){
        $subscriptions = \Modules\SubscriptionModule\Entities\Subscription::all();
        return response()->json($subscriptions);
    }
    public function apistore(Request $request){
        $data = $request->validate([
           'subscription_id' => 'required|exists:subscriptions,id',
           'amount' => 'required|numeric',
           'transaction_id' => 'nullable|string|max:255',
           'payment_method' => 'nullable|string|max:255',
        ]);
        $data['user_id'] = $request->user_id; // Assuming the user is authenticated
        $data['purchase_date'] = now(); // Set the purchase date to now
        $data['status'] = 'active'; // Default status for new purchases
        $subscription = \Modules\SubscriptionModule\Entities\BuySubscription::create($data);
        return response()->json($subscription, 201);
    }
}
