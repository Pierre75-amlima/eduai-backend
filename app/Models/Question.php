<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'contenu',
        'type',
        'options',
        'bonne_reponse',
        'points',
    ];

    protected $casts = [
        'options' => 'array', // JSON automatiquement converti en tableau
    ];

    /**
     * Le quiz parent de cette question.
     */
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }
}