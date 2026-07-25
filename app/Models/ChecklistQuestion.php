<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChecklistQuestion extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql_checklists';

    protected $table = 'checklist_questions';

    protected $fillable = [
        'role_id',
        'code',
        'question',
        'type',
        'order',
        'has_exception',
    ];

    protected $casts = [
        'role_id' => 'integer',
        'order' => 'float',
        'has_exception' => 'boolean',
    ];
}
