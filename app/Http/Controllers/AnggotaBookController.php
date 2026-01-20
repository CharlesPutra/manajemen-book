<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class AnggotaBookController extends Controller
{
    public function dashboard() {
        $datas = Book::latest()->get();
        return view('Anggota.dashboard',compact('datas'));
    }

    public function show(string $id) {
        $book = Book::findOrFail($id);
        return view('Anggota.show',compact('book'));
    }
}
