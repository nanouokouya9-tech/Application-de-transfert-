<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class File extends Model
{
    use HasFactory, HasUuids; // Génère automatiquement l'UUID
    protected $fillable = 
    ['original_name', 
    'storage_path',
     'extension', 
     'size', 
     'expires_at'];
}
