<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->paginate(20);
        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
{
    if ($request->filled('customer_id')) {
        $customer = Customer::findOrFail($request->customer_id);
        return redirect()
            ->route('customers.index')
            ->with('success', 'Existing customer selected: '.$customer->name);
    }

    $data = $request->validate([
        'name'    => ['required','string','max:120'],
        'phone'   => ['required','string','max:40'],
        'email'   => ['nullable','email','max:150'],
        'address' => ['nullable','string','max:255'],
    ]);

    $customer = Customer::firstOrCreate(
        ['phone' => $data['phone']],
        $data
    );

    $msg = $customer->wasRecentlyCreated
        ? 'Customer created'
        : 'Customer already exists (not created again)';

    return redirect()->route('customers.index')->with('success', $msg);
}


    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'phone' => ['required','string','max:40','unique:customers,phone,'.$customer->id],
            'email' => ['nullable','email','max:150'],
            'address' => ['nullable','string','max:255'],
        ]);

        $customer->update($data);
        return redirect()->route('customers.index')->with('success', 'Customer updated');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted');
    }
}
