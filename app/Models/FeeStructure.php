<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    protected $guarded = [];
    public function feeHead(){
    return $this->belongsTo(FeeHead::class,'fee_head_id');
    }
    public function academic_year(){
    return $this->belongsTo(Academic_Year::class,'academic_year_id');
    }
    public function class(){
    return $this->belongsTo(Classes::class,'class_id');
    }
}
