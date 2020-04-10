<?php

namespace App\Models;

use QCod\ImageUp\HasImageUploads;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasImageUploads;

    protected $imagesUploadPath = 'albums';
    protected static $imageFields = ['cover'];
}
