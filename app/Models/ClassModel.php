<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = ['name', 'section'];

    public function students()
    {
        return $this->hasMany(User::class, 'class_id');
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }
}