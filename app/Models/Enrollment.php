<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'progression',
        'complete_le',
        'inscrit_le',
    ];

    protected $casts = [
        'complete_le' => 'datetime',
        'inscrit_le'  => 'datetime',
    ];

    /**
     * L'étudiant inscrit.
     */
    public function etudiant()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Le cours concerné.
     */
    public function cours()
    {
        return $this->belongsTo(Course::class);
    }
}
