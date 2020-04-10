<?php

namespace App\Models;

use QCod\ImageUp\HasImageUploads;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasImageUploads;

    protected $imagesUploadPath = 'tags';
    protected static $imageFields = ['cover'];
}
