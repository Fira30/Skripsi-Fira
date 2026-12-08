<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CapaianBelajarController extends Controller
{
    public function index()
    {
        return view('pages.public.capaian_pembelajaran');
    }
}
