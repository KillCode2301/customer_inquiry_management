<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    // status is fillable for mass assignment; API currently sets it only in the controller.
    protected $fillable = ['name', 'email', 'category', 'subject', 'message', 'status'];
}
