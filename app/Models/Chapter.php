<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Chapter extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'titre',
        'ordre',
        'score_minimum',
    ];

    /**
     * Le cours parent de ce chapitre.
     */
    public function cours()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Les leçons de ce chapitre.
     */
    public function lecons()
    {
        return $this->hasMany(Lesson::class)->orderBy('ordre');
    }

    /**
     * Le quiz de ce chapitre.
     */
    public function quiz()
    {
        return $this->hasOne(Quiz::class);
    }
}