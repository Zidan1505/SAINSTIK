<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kost;

class KostImage extends Model
{
    protected $fillable = ['kost_id', 'foto'];

    // public function kost()
    // {
    //     return $this->belongsTo(Kost::class);
    // }
    public function takeOne()
    {
        return $this->hasOne(KostImage::class,'kost_id')->oldest();
    }

}

