<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapter_id',
        'titre',
        'tentatives_max',
    ];

    /**
     * Le chapitre parent de ce quiz.
     */
    public function chapitre()
    {
        return $this->belongsTo(Chapter::class);
    }

    /**
     * Les questions de ce quiz.
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}