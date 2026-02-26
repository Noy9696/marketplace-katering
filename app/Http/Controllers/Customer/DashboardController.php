<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $customer = Customer::findOrFail(session('customer_id'));
        $totalOrders = $customer->orders()->count();
        $recentOrders = $customer->orders()->with(['merchant', 'menu'])->latest()->take(5)->get();

        return view('customer.dashboard', compact('customer', 'totalOrders', 'recentOrders'));
    }

    public function profile()
    {
        $customer = Customer::findOrFail(session('customer_id'));
        return view('customer.profile', compact('customer'));
    }

    public function updateProfile(Request $request)
    {
        $customer = Customer::findOrFail(session('customer_id'));

        $request->validate([
            'name' => 'required',
            'company_name' => 'required',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'company_name' => $request->company_name,
            'address' => $request->address,
            'phone' => $request->phone,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $customer->update($data);
        session(['customer_name' => $customer->name]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
