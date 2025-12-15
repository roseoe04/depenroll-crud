<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolData extends Model
{
    use HasFactory;

    protected $table = 'schooldatas';

    protected $fillable = [
        'school',
        'school_year',
        'school_head',
        'no_of_shift',
        'total_classrooms',
    ];

    public function levels()
    {
        return $this->hasMany(SchoolLevel::class, 'schooldata_id');
    }
}
