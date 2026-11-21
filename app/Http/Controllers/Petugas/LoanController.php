<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Loan;

class LoanController extends Controller
{
    public function index()
    {
        return view('pages.petugas.loan.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $loan = Loan::findOrFail($id);
        if (!in_array($loan->status, ['dipinjam'])) {

            return redirect()->route('petugas.loan.index')->with('warning', 'Data dengan status ' . str_replace('_', '', ucwords($loan->status)) . ' tidak dapat diedit');
        }

        return view('pages.petugas.loan.edit', compact('loan'));
    }

    public function proses($id)
    {
        $loan = Loan::findOrFail($id);
        if (!in_array($loan->status, ['menunggu'])) {
            return redirect()->route('petugas.loan.index')->with('warning', 'Data dengan status meunggu yang dapat diproses');
        }

        return view('pages.petugas.loan.proses', compact('loan'));

    }
}
