<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\ReturnLoan;
use Illuminate\Http\Request;

class ReturnLoanController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.petugas.return.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $return = ReturnLoan::findOrFail($id);
            return view('pages.petugas.return.edit', compact('return'));
    }
}
