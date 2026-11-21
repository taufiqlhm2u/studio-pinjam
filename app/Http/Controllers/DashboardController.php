<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $lastData = Loan::query()
            ->with(['peminjam', 'petugas', 'item.category', 'returnLoan'])
            ->latest()
            ->limit(5)
            ->get();

        $myLastData = Loan::query()
            ->with(['peminjam', 'petugas', 'item.category', 'returnLoan'])
            ->where('peminjam_id', Auth::id())
            ->latest()
            ->limit(5)
            ->get();

        $alat = Item::count();
        $loan = Loan::count();
        $loanToday = Loan::whereDate('created_at', now()->format('Y-m-d'))->count();
        $ajukan = Loan::where('status', 'menunggu')->count();
        $dipinjam = Loan::where('status', ['dipinjam'])->count();
        $ajukan_kembali = Loan::where('status', ['ajukan_kembali'])->count();

        $myPinjam = Loan::where('peminjam_id', Auth::id())->count();
        $myPinjamM = Loan::where('peminjam_id', Auth::id())->where('status', 'dipinjam')->count();
        return view('pages.' . Auth::user()->role . '.dashboard', compact('ajukan', 'ajukan_kembali', 'alat', 'dipinjam', 'loan', 'loanToday', 'myPinjam', 'myPinjamM', 'lastData', 'myLastData'));
    }
}
