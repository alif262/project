<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    // ✅ Kolom yang bisa diisi
    protected $fillable = ['name', 'file'];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Task (jika ada)
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Helper aman untuk menghitung tasks
     */
    public function tasksCount()
    {
        return $this->tasks()->count() ?? 0;
    }
}

