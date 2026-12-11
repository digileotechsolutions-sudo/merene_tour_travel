<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationRequest extends Model
{
    protected $table = 'consultation_requests';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'country_of_interest',
        'help_needed',
    ];
}
