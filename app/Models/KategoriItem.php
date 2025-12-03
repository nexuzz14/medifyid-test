<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'kategori_items';

    protected $fillable = [
        'nama',
        'kode',
    ];

    public function items()
    {
        return $this->belongsToMany(
            MasterItem::class,
            'kategori_master_item',
            'kategori_item_id',
            'master_item_id'
        );
    }

}
