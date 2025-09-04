<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = Customer::count();
        $totalProducts = Product::count();
        $totalTransactions = Transaction::count();
        $totalUsers = User::count();
        $currentUser = Auth::user(); // user yang sedang login

        return view('dashboard', compact(
            'totalCustomers',
            'totalProducts',
            'totalTransactions',
            'totalUsers',
            'currentUser'
        ));
    }
}
