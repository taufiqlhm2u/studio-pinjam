<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Loan;
use App\Models\ReturnLoan;
use Exception;
use Illuminate\Support\Facades\Auth;

class ReturnLoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.admin.return.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $return = ReturnLoan::findOrFail($id);
            return view('pages.admin.return.edit', compact('return'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $return = Loan::findOrFail($id);

        if (!in_array($return->status, ['ditolak', 'dibatalkan', 'dikembalikan'])) {
            return redirect()->route('admin.return.index')->with('warning', 'Data dengan status ' . str_replace('_', '', ucwords($return->status)) . ' tidak dapat dihapus');
        }

        try {
            $return->delete();

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'hapus',
                'aktivitas' => 'Menghapus data peminjaman #' . $return->no_pjm
            ]);


            return redirect()->route('admin.return.index')->with('success', 'Berhasil menghapus data peminjaman');
        } catch (Exception $e) {
            return back()->with('error', 'Terjadi kesalah saat menghapus data peminjaman. silahkan coba lagi nanti');

        }
    }
}
