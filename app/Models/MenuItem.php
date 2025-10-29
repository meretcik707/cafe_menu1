<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    // app/Models/MenuItem.php
protected $fillable = ['category_id', 'name', 'image', 'price'];

}
