<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model {
    use HasFactory;

    protected $fillable = ['type', 'title', 'description', 'proposed_by', 'status'];

    public function proposer() {
        return $this->belongsTo(User::class, 'proposed_by');
    }
}