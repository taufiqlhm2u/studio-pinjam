<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReturnLoanController extends Controller
{
    public function index()
    {
        return view('pages.peminjam.return.index');
    }

}
