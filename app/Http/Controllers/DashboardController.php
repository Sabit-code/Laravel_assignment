<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $title = "Admin Dashboard";
        $userName = "HH Sabit";

        return view('dashboard', compact('title', 'userName'));
    }
}