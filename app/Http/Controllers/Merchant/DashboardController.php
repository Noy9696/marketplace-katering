<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index()
    {
        $merchant = Merchant::findOrFail(session('merchant_id'));
        $totalMenus = $merchant->menus()->count();
        $totalOrders = $merchant->orders()->count();
        $pendingOrders = $merchant->orders()->where('status', 'pending')->count();
        $recentOrders = $merchant->orders()->with(['customer', 'menu'])->latest()->take(5)->get();

        return view('merchant.dashboard', compact('merchant', 'totalMenus', 'totalOrders', 'pendingOrders', 'recentOrders'));
    }

    public function profile()
    {
        $merchant = Merchant::findOrFail(session('merchant_id'));
        return view('merchant.profile', compact('merchant'));
    }

    public function updateProfile(Request $request)
    {
        $merchant = Merchant::findOrFail(session('merchant_id'));

        $request->validate([
            'name' => 'required',
            'company_name' => 'required',
            'email' => 'required|email|unique:merchants,email,' . $merchant->id,
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'company_name' => $request->company_name,
            'address' => $request->address,
            'phone' => $request->phone,
            'description' => $request->description,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $merchant->update($data);
        session(['merchant_name' => $merchant->name]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
