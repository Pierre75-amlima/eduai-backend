<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lesson_id',
        'role',
        'contenu',
    ];

    /**
     * L'utilisateur auteur du message.
     */
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * La leçon de contexte du message.
     */
    public function lecon()
    {
        return $this->belongsTo(Lesson::class);
    }
}
