<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'message', 'phone_number', 'msg_subject'];

    protected $timestamp = true;
}
