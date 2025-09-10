<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'master_items';
    protected $fillable = ['kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier', 'category_id', 'photo', 'created_at', 'updated_at', 'deleted_at',];

    public $timestamps = true;

    function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
