<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barrows;
use Illuminate\Support\Facades\Auth;

class BarrowController extends Controller
{
    public function store(Request $request, $book_id){
        $user_id = Auth::id();

        $request->validate([
            'tanggal_peminjaman' => 'required|date',
            'tanggal_pengembalian' => 'required|date',
        ]);

        Barrows::create([
            'tanggal_peminjaman' => $request->input('tanggal_peminjaman'),
            'tanggal_pengembalian' => $request->input('tanggal_pengembalian'),
            'book_id' => $book_id,
            'user_id' => $user_id,
        ]);

        return redirect('/books');
    }
}
