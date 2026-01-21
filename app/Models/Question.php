<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id',
        'question',
        'option_1',
        'option_2',
        'option_3',
        'correct_answer',
        'order',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz:: class);
    }

    public function answers()
    {
        return $this->hasMany(QuizAnswer::class);
    }

    public function getOptionsAttribute()
    {
        $options = [
            $this->option_1,
            $this->option_2,
            $this->option_3,
            $this->correct_answer,
        ];
        shuffle($options);
        return $options;
    }
}