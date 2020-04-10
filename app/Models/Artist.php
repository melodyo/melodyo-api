<?php

namespace App\Models;

use QCod\ImageUp\HasImageUploads;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    use HasImageUploads;

    protected $imagesUploadPath = 'artists';
    protected static $imageFields = ['avatar'];
}
