<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Item;
use Exception;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.admin.item.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('pages.admin.item.create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = item::findOrFail($id);
         return view('pages.admin.item.edit', compact('item'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $item = Item::findOrFail($id);

         try {
            $item->delete();

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'hapus',
                'aktivitas' => 'Menghapus data alat ' . $item->nama
            ]);


            return redirect()->route('admin.item.index')->with('success', 'Berhasil menghapus data alat');
            } catch (Exception $e) {
                return back()->with('error', 'Terjadi kesalah saat menghapus data alat. silahkan coba lagi nanti');

            }
    }
}
