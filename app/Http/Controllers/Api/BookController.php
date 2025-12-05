<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use App\Traits\ApiResponder;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse; // Tambahkan ini agar type hint eksplisit

class BookController extends Controller
{
    use ApiResponder;

    public function index(Request $request): JsonResponse // Tambahkan type hint
    {
        $validator = Validator::make($request->all(), [
            'paginate' => 'nullable|integer|min:1|max:10', 
            'sort_year' => 'nullable|in:asc,desc',
        ]);

        if ($validator->fails()) {
            return $this->error('Validasi gagal', 422, $validator->errors());
        }
        
        $perPage = $request->query('paginate', 5);
        $sortYear = $request->query('sort_year', 'asc'); 

        // Query Sorting (TA Poin 2)
        $books = Book::orderBy('year', $sortYear)->paginate($perPage);

        // Global Response Format (TA Poin 3)
        return $this->success($books, 'Daftar buku berhasil dimuat.');
    }

    public function filterByYearRange(Request $request): JsonResponse // Tambahkan type hint
    {
        $minYear = $request->query('min_year');
        $maxYear = $request->query('max_year');
        $perPage = $request->query('paginate', 5);
        
        // Validasi cepat
        if (empty($minYear) || empty($maxYear)) {
             return $this->error('Parameter min_year dan max_year wajib diisi.', 400);
        }

        // Filter Rentang Tahun (TA Poin 1)
        $books = Book::whereBetween('year', [$minYear, $maxYear])
                     ->orderBy('year', 'asc')
                     ->paginate($perPage);

        return $this->success($books, 'Daftar buku berdasarkan rentang tahun berhasil dimuat.');
    }


    public function search(Request $request): JsonResponse
    {
        $title = $request->query('title');
        
        if (empty($title)) {
            return $this->error('Parameter title wajib diisi untuk pencarian.', 400);
        }

        $books = Book::where('title', 'like', "%{$title}%")->get();
        return $this->success($books, "Hasil pencarian untuk judul: '{$title}'");
    }

    public function filterByYear(Request $request): JsonResponse
    {
        $year = $request->query('year');
        
        if (empty($year)) {
            return $this->error('Parameter year wajib diisi untuk filtering.', 400);
        }

        $books = Book::where('year', $year)->get();
        return $this->success($books, "Hasil filter berdasarkan tahun terbit: '{$year}'");
    }

    public function filterByPublisherAndAuthor(Request $request): JsonResponse
    {
        $publisher = $request->query('publisher');
        $author = $request->query('author');
        
        $query = Book::query();
        $message = "Filter berdasarkan: ";

        if (!empty($publisher)) {
            $query->where('publisher', 'like', "%{$publisher}%");
            $message .= "Publisher '{$publisher}'";
        }

        if (!empty($author)) {
            $query->where('author', 'like', "%{$author}%");
            $message .= (!empty($publisher) ? " dan " : "") . "Author '{$author}'";
        }

        if (empty($publisher) && empty($author)) {
            return $this->error('Parameter publisher atau author wajib diisi.', 400);
        }

        $books = $query->get();

        return $this->success($books, $message);
    }
}