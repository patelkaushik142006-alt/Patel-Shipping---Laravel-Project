<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    // View All Customers + Search
    public function index(Request $request)
    {
        $search = $request->search;

        $customers = Customer::when($search, function ($query) use ($search) {
            $query->where('customer_code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('customers.index', compact('customers'));
    }

    // Add Customer Form
    public function create()
    {
        return view('customers.create');
    }

    // Save Customer
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'company_name' => 'nullable|string|max:255',
        'email' => 'required|email|unique:customers,email',
        'phone' => 'required|digits:10',
        'alternate_number' => 'nullable|digits:10',
        'address' => 'required|string',
        'city' => 'required|string',
        'state' => 'required|string',
        'pincode' => 'nullable|digits:6',
        'gst_number' => 'nullable|string|max:20',
        'registration_date' => 'required|date',
    ]);
 // Generate temporary customer code
    $validated['customer_code'] = 'TEMP-' . uniqid();

    $customer = Customer::create($validated);

    // Generate final customer code
    $customer->update([
        'customer_code' => 'CUS-' .
            str_pad($customer->id, 6, '0', STR_PAD_LEFT),
    ]);

    return redirect()->route('customers.index')
        ->with('success', 'Customer added successfully!');
    }
    // View Single Customer
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    // Edit Customer Form
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    // Update Customer
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'company_name' => 'nullable|string|max:150',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'phone' => 'required|digits:10',
            'alternate_number' => 'nullable|digits:10',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|digits:6',
            'gst_number' => 'nullable|string|max:20',
            'registration_date' => 'required|date',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully!');
    }

    // Delete Customer
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully!');
    }

    // Customer Shipment History
    public function history(Customer $customer)
    {
        $shipments = $customer->shipments()
            ->latest()
            ->paginate(10);

        return view('customers.history', compact('customer', 'shipments'));
    }
}