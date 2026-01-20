<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboard extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $availableBooks = Book::where('stock', '>', 0)->count();
        $outOfStockBooks = Book::where('stock', 0)->count();

        $latestBooks = Book::latest()->take(5)->get();

        $booksByYear = Book::select(
            DB::raw('year'),
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('year')
            ->orderBy('year')
            ->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'availableBooks',
            'outOfStockBooks',
            'latestBooks',
            'booksByYear'
        ));
    }
}
