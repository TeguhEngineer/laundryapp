<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DataKasirController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index() {
        $dataKasir = User::all();
        return view('dataKasir', compact('dataKasir'));
    }
}
