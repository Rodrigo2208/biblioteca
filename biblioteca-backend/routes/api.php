<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Author;
use App\Models\Book;

// TODO: Implementar suas rotas aqui

/*
 * 📋 Rotas esperadas após implementação:
 * 
 * Autores:
 * GET    /authors              - Listar autores (index)
 * POST   /authors              - Criar autor (store) 
 * GET    /authors/{id}         - Buscar autor (show)
 * PUT    /authors/{id}         - Atualizar autor (update)
 * DELETE /authors/{id}         - Excluir autor (destroy)
 * GET    /authors/{id}/books   - Livros do autor (books)
 * 
 * Livros:
 * GET    /books                - Listar livros (index)
 * POST   /books                - Criar livro (store)
 * GET    /books/{id}           - Buscar livro (show) 
 * PUT    /books/{id}           - Atualizar livro (update)
 * DELETE /books/{id}           - Excluir livro (destroy)
 */

// GET /authors - Lista todos os autores
Route::get('/authors', function () {
    return Author::all();
});

// POST /authors - Cria um novo autor
Route::post('/authors', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    return Author::create($request->all());
});

// GET /authors/{id} - Mostra um autor específico
Route::get('/authors/{id}', function ($id) {
    return Author::findOrFail($id);
});

// PUT /authors/{id} - Atualiza um autor
Route::put('/authors/{id}', function (Request $request, $id) {
    $author = Author::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    $author->update($request->all());

    return $author;
});

// DELETE /authors/{id} - Deleta um autor se não tiver livros
Route::delete('/authors/{id}', function ($id) {
    $author = Author::findOrFail($id);

    if ($author->books()->count() > 0) {
        return response()->json([
            'error' => 'Não é possível deletar um autor que possui livros cadastrados.'
        ], 400);
    }

    $author->delete();

    return response()->json(['message' => 'Autor deletado com sucesso.']);
});

// GET /authors/{id}/books - Lista os livros de um autor
Route::get('/authors/{id}/books', function ($id) {
    $author = Author::findOrFail($id);

    return $author->books;
});


// GET /books - Lista todos os livros
Route::get('/books', function () {
    return Book::all();
});

// POST /books - Cria um novo livro
Route::post('/books', function (Request $request) {
    $request->validate([
        'title' => 'required|string|max:255',
        'author_id' => 'required|exists:authors,id',
    ]);

    return Book::create($request->all());
});

// GET /books/{id} - Mostra um livro específico
Route::get('/books/{id}', function ($id) {
    return Book::findOrFail($id);
});

// PUT /books/{id} - Atualiza um livro
Route::put('/books/{id}', function (Request $request, $id) {
    $book = Book::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'author_id' => 'required|exists:authors,id',
    ]);

    $book->update($request->all());

    return $book;
});

// DELETE /books/{id} - Deleta um livro
Route::delete('/books/{id}', function ($id) {
    $book = Book::findOrFail($id);

    $book->delete();

    return response()->json(['message' => 'Livro deletado com sucesso.']);
});