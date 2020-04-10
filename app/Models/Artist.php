<?php

namespace App\Models;

use QCod\ImageUp\HasImageUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Artist extends Model
{
    use HasImageUploads, SoftDeletes;

    protected $imagesUploadPath = 'artists';
    protected static $imageFields = ['avatar'];
}
