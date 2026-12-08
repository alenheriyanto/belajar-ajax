<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/** Modul 2: form biasa vs form AJAX. */
class DemoController extends Controller
{
    public function index()
    {
        return view('demo', ['jam' => now('Asia/Jakarta')->format('H:i:s')]);
    }

    // Versi biasa: balas dengan redirect -> halaman reload
    public function sapaNormal(Request $request)
    {
        $nama = $request->validate(['nama' => 'required|max:40'])['nama'];

        return back()->with('sapa', "Halo, {$nama}!");
    }

    // Versi AJAX: balas dengan JSON -> halaman TIDAK reload
    public function sapaAjax(Request $request)
    {
        $nama = $request->validate(['nama' => 'required|max:40'])['nama'];

        return response()->json(['pesan' => "Halo, {$nama}!"]);
    }
}
