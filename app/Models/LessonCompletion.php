<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LessonCompletion extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'lesson_id',
        'complete_le',
    ];

    protected $casts = [
        'complete_le' => 'datetime',
    ];

    /**
     * L'étudiant qui a complété la leçon.
     */
    public function etudiant()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * La leçon complétée.
     */
    public function lecon()
    {
        return $this->belongsTo(Lesson::class);
    }
}