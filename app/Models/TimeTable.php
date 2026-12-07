<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeTable extends Model
{
    protected $guarded = [];

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }
    public function day()
    {
        return $this->belongsTo(Day::class, 'day_id');
    }
    public function class()
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }
  
    
}
