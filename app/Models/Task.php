<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model {
    use HasFactory;

    protected $fillable = ['title', 'project_id', 'assignee_id', 'deadline', 'status', 'created_by'];

    public function project() {
        return $this->belongsTo(Project::class);
    }

    public function assignee() {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }
}