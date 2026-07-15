<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $table = 'persons';

    protected $fillable = [
        'full_name', 'father_name', 'dob', 'age', 'gender', 'marital_status',
        'mobile', 'email', 'address', 'city', 'district', 'state', 'country', 'pincode',
        'qualification', 'college_name', 'year_of_passing', 'percentage',
        'photo', 'languages', 'interests', 'status',
    ];
}
