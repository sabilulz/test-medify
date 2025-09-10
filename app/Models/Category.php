<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';
    protected $fillable = ['code', 'name',  'created_at', 'updated_at',];

    public $timestamps = true;

    function masterItems()
    {
        return $this->hasMany(MasterItem::class, 'category');
    }
}
