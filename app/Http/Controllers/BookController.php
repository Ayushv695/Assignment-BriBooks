<?php

namespace App\Http\Controllers;

use App\Http\Requests\Book\CreateRequest;
use App\Http\Requests\Book\UpdateRequest;
use App\Models\Book;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;

class BookController extends Controller
{
    use ImageUploadTrait;
    public function index(Request $request, Book $query)
    {
        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min($perPage, 100));

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%');
            });
        }

        $books = $query->orderBy('published_date', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $books->items(),
            'meta'    => [
                'current_page' => $books->currentPage(),
                'per_page'     => $books->perPage(),
                'total'        => $books->total(),
                'last_page'    => $books->lastPage(),
            ],
        ],200);
    }

    public function store(CreateRequest $request)
    {
        $validated = $request->validated();

        $validated['cover_image'] = $this->uploadImage($request,'cover_image',Book::COVER_IMAGE);

        $book = Book::create($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Book created successfully.',
            'data'    => $book,
        ], 201);
    }

    public function show(int $id)
    {
        try{
            $book = Book::findOrFail($id);

            return response()->json([
                'success' => true,
                'data'    => $book,
            ],200);

        }catch(\Exception $e){
            return $this->responseBody(false,"Book not found.",404);
        }
    }

    public function update(UpdateRequest $request, int $id)
    {
        try{
            $validated = $request->validated();
            $book = Book::findOrFail($id);

            $validated['cover_image'] = $this->updateImage($request,$book,'cover_image',Book::COVER_IMAGE);
            $book->update($validated);

            return $this->responseBody(true,"Book updated successfully.",200);

        }catch(\Exception $e){
            return $this->responseBody(false,"Book not found.",404);
        }
    }

    public function destroy(int $id)
    {
        try{
            $book = Book::findOrFail($id);
            $this->deleteImage($book->cover_image,Book::COVER_IMAGE);
            $book->softDelete();
            
            return $this->responseBody(true,"Book deleted successfully.",200);

        }catch(\Exception $e){
            return $this->responseBody(false,"Book not found.",404);
        }
    }

    protected function responseBody($status,$message,$status_code = 200){
        return response()->json([
            'success' => $status,
            'message' => $message,
        ], $status_code);
    }
}
