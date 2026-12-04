<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    public function index() 
    {
        return response()->json([
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'total_loans' => Loan::where('status', 'dipinjam')->count(),
        ]);
    }
}
