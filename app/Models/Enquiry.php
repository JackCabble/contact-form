<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected$fillable = [
        'name' => 'required',
        'email' => 'required|email',
        'telephone' => 'required',
        'service' => 'required',
        'message' => 'required',
    ];
}
