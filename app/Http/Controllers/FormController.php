<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class FormController extends Controller
{
public function storeform(Request $request)
{
    $valid = $request->validate([
        'nama'   => 'required|string|max:20',
        'jumlah' => 'required|integer|min:1',
        'note'  => 'nullable|max:300',
    ],[

        'nama.max' => '"NAMA" hanya boleh berisi 20 karakter.',
        'jumlah.integer' => '"JUMLAH" hanya boleh berisi angka.',
        'jumlah.min' => 'nominal pesanan minimal 1.',
        'note.max' => '"CATATAN" hanya boleh berisi 300 karakter'
    ]);

        Order::create([
            'nama'   => $valid['nama'],
            'jumlah' => $valid['jumlah'],
            'pesan'  => $valid['note'] ?? null,
            'tranid' => Str::upper(Str::random(12))
        ]);

        return redirect()->back()->with([
            'pesan' => 'Pesanan Berhasil di tambahkan!!',
        ]);
    }
}
