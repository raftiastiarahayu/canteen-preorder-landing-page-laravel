<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    //
    public function index()
{
    $judul = "Canteen Preorder System";
    $menu = [
        ["nama" => "Nasi Goreng", "harga" => "15000"],
        ["nama" => "Mie Ayam", "harga" => "12000"],
        ["nama" => "Es Teh", "harga" => "5000"]
    ];

    return view('pages.home', compact('judul', 'menu'));
}
}
