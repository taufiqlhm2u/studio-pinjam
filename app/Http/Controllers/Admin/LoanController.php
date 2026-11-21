<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Loan;
use Exception;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.admin.loan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.loan.create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $loan = Loan::findOrFail($id);
        if (!in_array($loan->status, ['dipinjam'])) {

            return redirect()->route('admin.loan.index')->with('warning', 'Data dengan status ' . str_replace('_', '', ucwords($loan->status)) . ' tidak dapat diedit');
        }
        
        return view('pages.admin.loan.edit', compact('loan'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $loan = Loan::findOrFail($id);

        if (!in_array($loan->status, ['ditolak', 'dibatalkan', 'dikembalikan'])) {
            return redirect()->route('admin.loan.index')->with('warning', 'Data dengan status ' . str_replace('_', '', ucwords($loan->status)) . ' tidak dapat dihapus');
        }

        try {
            $loan->delete();

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'hapus',
                'aktivitas' => 'Menghapus data peminjaman #' . $loan->no_pjm
            ]);


            return redirect()->route('admin.loan.index')->with('success', 'Berhasil menghapus data peminjaman');
        } catch (Exception $e) {
            return back()->with('error', 'Terjadi kesalah saat menghapus data peminjaman. silahkan coba lagi nanti');

        }
    }

    public function proses($id)
    {
        $loan = Loan::findOrFail($id);
        if (!in_array($loan->status, ['menunggu'])) {
            return redirect()->route('admin.loan.index')->with('warning', 'Data dengan status meunggu yang dapat diproses');
        }

        return view('pages.admin.loan.proses', compact('loan'));

    }
}
