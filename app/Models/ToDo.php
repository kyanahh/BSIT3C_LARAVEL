<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToDo extends Model
{
    // table = 'todos'
    protected $table = 'todo';
    protected $fillable = ['user_id', 'task'];
}
