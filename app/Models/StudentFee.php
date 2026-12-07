<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFee extends Model
{
    protected $guarded = [];
      public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
      public function fee_structure()
    {
        return $this->belongsTo(FeeStructure::class, 'fee_structure_id');
    }
    protected $casts = [
    'payment_date' => 'date',
];
}
