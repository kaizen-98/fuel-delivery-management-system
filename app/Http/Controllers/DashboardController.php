<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Delivery;

class DashboardController extends Controller
{
    public function index()
    {
        $customerCount = Customer::count();
        $deliveryCount = Delivery::count();
        $pendingDeliveries = Delivery::where('status','Pending')->count();

        return view('dashboard', compact(
            'customerCount',
            'deliveryCount',
            'pendingDeliveries'
        ));
    }
}