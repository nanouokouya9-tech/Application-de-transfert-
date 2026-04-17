<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:20480', // Limite 20Mo
        ]);

        $uploadedFile = $request->file('file');
        
        // Stockage dans storage/app/public/shared_files
        $path = $uploadedFile->store('shared_files', 'public');

        $fileEntry = File::create([
            'original_name' => $uploadedFile->getClientOriginalName(),
            'storage_path'  => $path,
            'extension'     => $uploadedFile->getClientOriginalExtension(),
            'size'          => $uploadedFile->getSize(),
            'expires_at'    => now()->addDays(7),
        ]);

        return response()->json([
            // Ajout de /api/ si votre route est dans api.php
            'download_url' => url('/api/files/download/' . $fileEntry->id),
            'id' => $fileEntry->id
        ], 201);
    }

    // --- CETTE FONCTION MANQUAIT ---
    public function download($id)
    {
        $fileEntry = File::findOrFail($id);

        // On vérifie si le fichier existe sur le disque 'public'
        if (!Storage::disk('public')->exists($fileEntry->storage_path)) {
            return response()->json(['error' => 'Fichier physique introuvable'], 404);
        }

        // Retourne le fichier pour le téléchargement avec son nom d'origine
        return Storage::disk('public')->download(
            $fileEntry->storage_path, 
            $fileEntry->original_name
        );
    }
}