<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panel extends Model
{
    protected $table = 'panels'; 

    // هاد الحقول هي اللي كتعمر من الـ Seeder أو يدوياً
    protected $fillable = ['name', 'grafana_url', 'module', 'category', 'active'];
}