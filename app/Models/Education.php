<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = [
        'employee_id',
        'level',
        'institution_name',
        'field_of_study',
        'start_year',
        'end_year',
        'gpa',
        'notes',
    ];

    protected $casts = [
        'gpa' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
