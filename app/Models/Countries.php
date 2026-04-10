<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Countries extends Model
{
    protected $table = 'countries';
    protected $guarded = []; // يمكن تركها فارغة للسماح بالكتابة الجماعية
}