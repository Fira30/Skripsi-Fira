<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Murid;

abstract class Controller
{
    protected function currentMurid(Request $request)
    {
        $nisn = session('murid_nisn') ?? $request->cookie('murid_nisn');
        return $nisn ? Murid::where('nisn', $nisn)->first() : null;
    }
}
