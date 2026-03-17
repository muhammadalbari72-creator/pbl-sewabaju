<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = "Albari";
        $totalBarang = 100;
        $barangMasuk = 20;
        $barangKeluar = 10;

        return view('dashboard', compact('user', 'totalBarang', 'barangMasuk', 'barangKeluar'));
    }
}