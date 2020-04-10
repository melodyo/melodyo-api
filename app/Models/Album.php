<?php

namespace App\Models;

use QCod\ImageUp\HasImageUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Album extends Model
{
    use HasImageUploads, SoftDeletes;

    protected $imagesUploadPath = 'albums';
    protected static $imageFields = ['cover'];
}
