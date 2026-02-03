<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $primaryKey = 'PenjualanID';
    protected $guarded = [];

   public function detailpenjualans()
{
    return $this->hasMany(DetailPenjualan::class, 'PenjualanID', 'PenjualanID');
}

}
