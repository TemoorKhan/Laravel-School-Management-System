<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsignSubject extends Model
{
   protected $guarded = [];
   public function class(){
    return $this->belongsTo(Classes::class,'class_id');
   }

   public function subject(){
    return $this->belongsTo(Subject::class,'subject_id');
   }
}
