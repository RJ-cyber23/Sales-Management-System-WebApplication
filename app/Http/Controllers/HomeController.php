<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function Home()
    {
        $sales = new \App\Models\SalesReadModel();
        $retrieve = $sales->ReadSalesModel();
        return view('Home', compact('retrieve'));
    }
}
