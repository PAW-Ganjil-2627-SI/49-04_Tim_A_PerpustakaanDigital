<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = ['isbn', 'judul', 'pengarang', 'kategori', 'tahun_terbit'];
}
