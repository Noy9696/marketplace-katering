<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = Merchant::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('company_name', 'like', "%$keyword%")
                  ->orWhere('description', 'like', "%$keyword%")
                  ->orWhere('address', 'like', "%$keyword%");
            });
        }

        if ($request->filled('location')) {
            $query->where('address', 'like', '%' . $request->location . '%');
        }

        $merchants = $query->withCount('menus')->get();

        return view('customer.search', compact('merchants'));
    }

    public function show(Merchant $merchant)
    {
        $merchant->load('menus');
        return view('customer.merchant_detail', compact('merchant'));
    }
}
