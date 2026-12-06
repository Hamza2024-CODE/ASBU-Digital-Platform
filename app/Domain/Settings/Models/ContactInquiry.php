<?php

namespace App\Domain\Settings\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInquiry extends Model
{
    protected $fillable = ['locale', 'name', 'organization', 'email', 'subject', 'message', 'status', 'ip_address'];
}
