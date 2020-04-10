<?php

namespace App\Models;

use QCod\ImageUp\HasImageUploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tag extends Model
{
    use HasImageUploads, SoftDeletes;

    protected $imagesUploadPath = 'tags';
    protected static $imageFields = ['cover'];
}
