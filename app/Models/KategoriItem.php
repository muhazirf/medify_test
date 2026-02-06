<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriItem extends Model
{
    use HasFactory;

    protected $table = 'category_items';

    protected $fillable = [
        'kode',
        'nama',
    ];

    public function masterItems()
    {
        return $this->belongsToMany(MasterItem::class, 'master_item_kategori_item', 'kategori_item_id', 'master_item_id');
    }
}
