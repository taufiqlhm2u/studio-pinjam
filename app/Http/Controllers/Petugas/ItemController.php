<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;

class ItemController extends Controller
{
    public function index()
    {
        return view('pages.petugas.item.index');
    }
}
