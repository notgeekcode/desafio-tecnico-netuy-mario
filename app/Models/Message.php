<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    //Permiso de escritura
    protected $fillable = ['ticket_id', 'content', 'author', 'author_type'];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}
