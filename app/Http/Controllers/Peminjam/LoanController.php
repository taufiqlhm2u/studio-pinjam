<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        return view('pages.peminjam.loan.index');
    }
    public function create()
    {
        return view('pages.peminjam.loan.create');
    }
}
