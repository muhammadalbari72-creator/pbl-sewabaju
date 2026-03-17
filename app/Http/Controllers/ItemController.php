<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = [
            ["nama" => "Baju", "stok" => 10],
            ["nama" => "Jaket", "stok" => 5],
        ];

        return view('items', compact('items'));
    }
}