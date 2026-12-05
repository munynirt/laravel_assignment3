<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\factories\HasFactory;


class contact extends Model{

use HasFactory;

protected $fillable = [
    'name',
    'email',
    'topic',
    'message',
];
}
