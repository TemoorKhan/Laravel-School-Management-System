<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignTeacherToClass extends Model
{
  protected $guarded = [];

  public function subject(){
    return $this->belongsTo(Subject::class,'subject_id');
  }
  public function teacherData(){
    return $this->belongsTo(Teacher::class,'teacher');
  }
  public function class(){
    return $this->belongsTo(Classes::class,'class_id');
  }


}
