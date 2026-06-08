<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'chapter_id',
        'titre',
        'type',
        'contenu',
        'fichier',
        'ordre',
        'duree_minutes',
    ];

    /**
     * Le chapitre parent de cette leçon.
     */
    public function chapitre()
    {
        return $this->belongsTo(Chapter::class);
    }

    /**
     * Les complétions de cette leçon.
     */
    public function completions()
    {
        return $this->hasMany(LessonCompletion::class);
    }

    /**
     * Les messages du chat IA liés à cette leçon.
     */
    public function messagesChat()
    {
        return $this->hasMany(ChatMessage::class);
    }
}