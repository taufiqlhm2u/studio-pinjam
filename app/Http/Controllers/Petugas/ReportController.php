<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $data = Loan::query()
            ->with([ 'peminjam', 'petugas', 'item.category', 'returnLoan'])
            ->latest()
            ->get();

            return view('pages.petugas.laporan', compact('data'));
    }
}
