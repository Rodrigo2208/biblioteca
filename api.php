<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Author;
use App\Models\Book;

// --- ROTAS DE AUTORES ---

// GET /authors - Lista todos os autores
Route::get('/authors', function () {
    return Author::all();
});

// POST /authors - Cria um novo autor
Route::post('/authors', function (Request $request) {
    $request->validate([
        'nome' => 'required|string|min:2|max:255',
        'bio' => 'nullable|string|max:1000',
    ]);

    return Author::create($request->only(['nome', 'bio']));
});

// GET /authors/{id} - Mostra um autor específico
Route::get('/authors/{id}', function ($id) {
    return Author::findOrFail($id);
});

// PUT /authors/{id} - Atualiza um autor
Route::put('/authors/{id}', function (Request $request, $id) {
    $author = Author::findOrFail($id);

    $request->validate([
        'nome' => 'required|string|min:2|max:255',
        'bio' => 'nullable|string|max:1000',
    ]);

    $author->update($request->only(['nome', 'bio']));

    return $author;
});

// DELETE /authors/{id} - Deleta um autor se não tiver livros
Route::delete('/authors/{id}', function ($id) {
    $author = Author::findOrFail($id);

    if ($author->books()->count() > 0) {
        return response()->json([
            'error' => 'Não é possível deletar um autor que possui livros cadastrados.'
        ], 409);
    }

    $author->delete();

    return response()->json(['message' => 'Autor deletado com sucesso.']);
});

// GET /authors/{id}/books - Lista os livros de um autor
Route::get('/authors/{id}/books', function ($id) {
    $author = Author::findOrFail($id);

    return $author->books;
});

// --- ROTAS DE LIVROS ---

// GET /books - Lista todos os livros
Route::get('/books', function () {
    return Book::all();
});

// POST /books - Cria um novo livro
Route::post('/books', function (Request $request) {
    $request->validate([
        'titulo' => 'required|string|max:255',
        'autor_id' => 'required|exists:authors,id',
    ]);

    return Book::create($request->only(['titulo', 'autor_id']));
});

// GET /books/{id} - Mostra um livro específico
Route::get('/books/{id}', function ($id) {
    return Book::findOrFail($id);
});

// PUT /books/{id} - Atualiza um livro
Route::put('/books/{id}', function (Request $request, $id) {
    $book = Book::findOrFail($id);

    $request->validate([
        'titulo' => 'required|string|max:255',
        'autor_id' => 'required|exists:authors,id',
    ]);

    $book->update($request->only(['titulo', 'autor_id']));

    return $book;
});

// DELETE /books/{id} - Deleta um livro
Route::delete('/books/{id}', function ($id) {
    $book = Book::findOrFail($id);

    $book->delete();

    return response()->json(['message' => 'Livro deletado com sucesso.']);
});
