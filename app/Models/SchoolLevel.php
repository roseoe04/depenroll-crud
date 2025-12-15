<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolLevel extends Model
{
    use HasFactory;

    protected $table = 'schoollevels';

    protected $fillable = [
        'schooldata_id',
        'level',
        'actual_classrooms',
        'enrollment',
        'actual_classes',
        'class_size',
        'max_classes',
        'actual_teachers',
        'required_teachers',
        'excess_teachers',
        'teacher_shortage',
        'remarks',
    ];

    public function schooldata()
    {
        return $this->belongsTo(SchoolData::class, 'schooldata_id');
    }
}
