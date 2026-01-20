<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class AdminBookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Book::latest()->get();
        return view('Admin.Book.index',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.Book.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required',
            'stock' => 'required'
        ]);
        Book::create($request->all());
        return redirect()->route('admin.books.index')->with('success','data berhasil di tambhakan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        return view('Admin.Book.edit',compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $update = Book::findOrFail($id);
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required',
            'stock' => 'required'
        ]);
        $update->update($request->all());
        return redirect()->route('admin.books.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $delete = Book::findOrFail($id);
        $delete->delete();

        return redirect()->route('admin.books.index')->with('success', 'data berhasil di hapus');
    }
}
