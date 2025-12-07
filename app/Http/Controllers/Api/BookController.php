<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use App\Helpers\ApiResponse;

class BookController extends Controller
{
    // ============================================
    // 1. INDEX + VALIDATION PAGINATE
    // ============================================
    public function index(Request $request)
    {
        // Validasi paginate
        $request->validate([
            'paginate' => 'integer|min:1|max:10'
        ], [
            'paginate.integer' => 'The paginate field must be a positive integer.',
            'paginate.min' => 'Paginate must be at least 1.',
            'paginate.max' => 'Paginate may not be greater than 10.',
        ]);

        $paginate = $request->query('paginate', 10);

        return ApiResponse::success(
            'Data retrieved successfully',
            Book::paginate($paginate)
        );
    }

    // ============================================
    // 2. SEARCH BY TITLE
    // ============================================
    public function search(Request $request)
    {
        $title = $request->query('title');

        $result = Book::where('title', 'like', "%{$title}%")->get();

        return ApiResponse::success(
            "Hasil pencarian untuk title: {$title}",
            $result
        );
    }

    // ============================================
    // 3. FILTER BY YEAR
    // ============================================
    public function filterByYear(Request $request)
    {
        $year = $request->query('year');

        $result = Book::where('year', $year)->get();

        return ApiResponse::success(
            "Filter berdasarkan tahun: {$year}",
            $result
        );
    }

    // ============================================
    // 4. FILTER BY PUBLISHER + AUTHOR
    // ============================================
    public function filterByPublisherAndAuthor(Request $request)
    {
        $publisher = $request->query('publisher');
        $author = $request->query('author');

        $result = Book::where('publisher', $publisher)
                      ->where('author', $author)
                      ->get();

        return ApiResponse::success(
            "Filter berdasarkan publisher & author",
            $result
        );
    }

    // ============================================
    // 5. FILTER RANGE TAHUN
    // ============================================
    public function range(Request $request)
    {
        $request->validate([
            'start' => 'required|integer',
            'end'   => 'required|integer|gte:start'
        ]);

        $start = $request->query('start');
        $end   = $request->query('end');

        $result = Book::whereBetween('year', [$start, $end])->get();

        return ApiResponse::success(
            "Filter berdasarkan rentang tahun {$start} - {$end}",
            $result
        );
    }

    // ============================================
    // 6. SORTING ASC / DESC
    // ============================================
    public function sort(Request $request)
    {
        $request->validate([
            'order' => 'in:asc,desc'
        ]);

        $order = $request->query('order', 'asc');

        $result = Book::orderBy('year', $order)->get();

        return ApiResponse::success(
            "Sorting berdasarkan tahun ({$order})",
            $result
        );
    }
}
