<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardRecord extends Model
{
    protected $fillable = [
    'office',
    'department',
    'patient_name',
    'amount',
    'record_date',
    'status',
];
}
