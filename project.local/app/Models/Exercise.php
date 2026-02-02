<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Exercise extends Model
{

    protected $fillable = ['topic_id', 'name', 'text', 'code_template'];
    
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }
    
    public function answer(): HasOne
    {
        return $this->hasOne(Answer::class, 'exercise_id');
    }

    public function clue(): HasOne
    {
        return $this->hasOne(Clue::class, 'exercise_id');
    }
}