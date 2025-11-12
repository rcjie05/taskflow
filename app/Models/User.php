<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable {
    use HasApiTokens, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'points'];

    protected $hidden = ['password'];

    public function projects() {
        return $this->hasMany(Project::class, 'created_by');
    }

    public function tasks() {
        return $this->hasMany(Task::class, 'created_by');
    }

    public function assignedTasks() {
        return $this->hasMany(Task::class, 'assignee_id');
    }

    public function proposals() {
        return $this->hasMany(Proposal::class, 'proposed_by');
    }

    public function messages() {
        return $this->hasMany(Message::class, 'from');
    }
}