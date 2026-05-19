<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // Afficher tous les livres
    public function index()
    {
        return response()->json(Book::all(), 200);
    }

    // Ajouter un livre
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3',
            'author' => 'required',
            'year' => 'nullable|integer'
        ]);

        $book = Book::create($request->all());

        return response()->json([
            'message' => 'Livre ajouté avec succès',
            'data' => $book
        ], 201);
    }

    // Afficher un seul livre
    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Livre introuvable'
            ], 404);
        }

        return response()->json($book, 200);
    }

    // Modifier un livre
    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Livre introuvable'
            ], 404);
        }

        $book->update($request->all());

        return response()->json([
            'message' => 'Livre modifié avec succès',
            'data' => $book
        ], 200);
    }

    // Supprimer un livre
    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'message' => 'Livre introuvable'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'message' => 'Livre supprimé avec succès'
        ], 200);
    }
}
