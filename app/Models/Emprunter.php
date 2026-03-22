<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprunter extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'livre_id', 'status'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function livre()
    {
        return $this->belongsTo(Livre::class);
    }
}
