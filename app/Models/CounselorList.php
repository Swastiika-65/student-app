<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CounselorList extends Model
{
   use HasFactory;

    protected $table = 'counselor_list';

    protected $fillable = [
        'provider_name',
        'name_of_firm', 
        'address', 
        'phone', 
        'email', 
        'VRTWC_specialty', 
        'languages', 
    ];
    
}