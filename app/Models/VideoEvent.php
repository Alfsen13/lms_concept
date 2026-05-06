<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoEvent extends Model
{
    protected $fillable = ['video_id', 'timestamp', 'question_id'];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
