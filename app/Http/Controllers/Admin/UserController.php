<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.admin.user.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.admin.user.create');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::findOrFail($id);
        return view('pages.admin.user.edit', compact('user'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        try {
            $user->delete();

            Activity::create([
                'user_id' => Auth::id(),
                'jenis' => 'hapus',
                'aktivitas' => 'Menghapus data user ' . $user->nama
            ]);


            return redirect()->route('admin.user.index')->with('success', 'Berhasil menghapus data user');
        } catch (Exception $e) {
            return back()->with('error', 'Terjadi kesalah saat menghapus data user. silahkan coba lagi nanti');

        }
    }
}
