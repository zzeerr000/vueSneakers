<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Added_Items extends Model
{
    use HasFactory;

    protected $connection = 'added_items';
    protected $table = 'added_items';
    protected $fillable = ['title', 'price', 'imageUrl', 'isLiked', 'isAdded', 'parentId', 'quantity'];
    public $timestamps = false;
}
