<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Liked_items extends Model
{
    use HasFactory;

    protected $connection = 'liked_items';
    protected $fillable = ['parentId'];
    public $timestamps = false;
}
