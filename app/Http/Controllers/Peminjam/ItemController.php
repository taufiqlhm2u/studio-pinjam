<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;

class ItemController extends Controller
{
    public function index()
    {
        return view('pages.peminjam.item.index');
    }
}
