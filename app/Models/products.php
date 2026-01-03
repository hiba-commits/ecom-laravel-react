<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class products extends Model
{
    protected $table="products";

    // function category()
    // {
    //     return $this->hasone(categorymodel::class,'id','catid');
    // }

    public function category()
    {
    return $this->belongsTo(categorymodel::class, 'catid');
    }

    protected $fillable = [
        'name',
        'description',
        'price',
        'productionDate',
        'type',
        'picture',
        'catid'
    ];
}
