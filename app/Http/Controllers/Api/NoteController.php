<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\NoteCollection;
use App\Models\Notes;
use Laravel\Prompts\Note;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\NoteResource;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return new NoteCollection(NoteResource::collection(Notes::all()));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
        'title' => 'required|string|max:255',
        'desc' => 'required|string',
        'user_id' => 'integer'
    ]);

    $notes = Notes::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Data member berhasil ditambahkan',
        'data' => $notes
    ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $notes = Notes::find($id);

        if (!$notes) {
            return response()->json([
                'success' => false,
                'message' => 'Notes tidak di temukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $notes
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $notes = Notes::find($id);

        if (!$notes) {
            return response()->json([
                'success' => false,
                'message' => 'Notes tidak di temukan'
            ], 404);
        }

         $validated = $request->validate([
        'title' => 'required|string|max:255',
        'desc' => 'required|string',
        'user_id' => 'integer'
    ]);

    $notes->update($validated);

    return response()->json ([
        'success' => true,
        'message' => 'Notes berhasil di update',
        'data' => $notes
    ]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $notes = Notes::find($id);
        if (!$notes) {
            return response()->json([
                'success' => false,
                'message' => 'Notes tidak di temukan'
            ], 404);
        }

        $notes->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil menghapus Note'
        ]);
    }
}
