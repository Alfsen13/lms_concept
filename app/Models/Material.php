<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = ['title', 'content', 'type', 'access_level', 'class_id', 'teacher_id'];

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function canAccess(User $user = null)
    {
        // Public materials can be accessed by anyone
        if ($this->access_level === 'public') {
            return true;
        }

        $user = $user ?: auth()->user();
        if (!$user) {
            // Unauthenticated users can only access public materials
            return false;
        }

        switch ($this->access_level) {
            case 'public':
                return true;
            case 'class':
                return $this->classRoom->students->contains($user) || $this->teacher_id == $user->id;
            case 'private':
                return $this->teacher_id == $user->id;
            default:
                return false;
        }
    }
}
