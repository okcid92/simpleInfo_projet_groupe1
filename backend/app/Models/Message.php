<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'author_id',
    ];

    protected $appends = ['author'];

    public function user()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function getAuthorAttribute()
    {
        return $this->user->name ?? 'Utilisateur supprimé';
    }
}