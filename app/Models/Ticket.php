<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    //Permiso de escritura
    protected $fillable = ['title', 'status', 'initial_message'];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
