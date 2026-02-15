<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $sales = Sale::with('customer')->latest('sold_at')->paginate(20);
        return view('invoice.index', compact('sales'));
    }
}
