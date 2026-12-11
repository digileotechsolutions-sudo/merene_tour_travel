<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteContent extends Model
{
    protected $table = 'site_content';

    public $timestamps = false;

    protected $fillable = [
        'kind',
        'title',
        'body',
        'mime',
        'media',
        'storage_path',
    ];
}
