<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChecklistAnswer extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'mysql_checklists';

    protected $fillable = [
        'checklist_id',
        'checklist_question_id',
        'talent_id',
        'answer',
        'remarks',
    ];

    protected $casts = [
        'checklist_id' => 'integer',
        'checklist_question_id' => 'integer',
        'talent_id' => 'integer',
    ];
}
