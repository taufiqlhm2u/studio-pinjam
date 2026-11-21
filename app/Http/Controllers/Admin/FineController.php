<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fine;

class FineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.admin.fine.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Fine::count() > 0) {
            return redirect()->route('admin.fine.index')->with('warning', 'Denda hanya bisa diedit dan tidak bisa ditambah lagi');
        }
        return view('pages.admin.fine.create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $fine = Fine::findOrFail($id);
        return view('pages.admin.fine.edit', compact('fine'));
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(string $id)
    // {
    //      $category = Category::findOrFail($id);

    //      try {
    //         $category->delete();

    //         Activity::create([
    //             'user_id' => Auth::id(),
    //             'jenis' => 'hapus',
    //             'aktivitas' => 'Menghapus data kategori ' . $category->nama
    //         ]);


    //         return redirect()->route('admin.category.index')->with('success', 'Berhasil menghapus data kategori');
    //         } catch (Exception $e) {
    //             return back()->with('error', 'Terjadi kesalah saat menghapus data kategori. silahkan coba lagi nanti');

    //         }
    // }
}
