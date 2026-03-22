<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'auteur', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class);
    }
}
