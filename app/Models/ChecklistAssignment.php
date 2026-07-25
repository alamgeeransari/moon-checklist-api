<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChecklistAssignment extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql_checklists';

    protected $table = 'checklist_assignments';

    protected $fillable = [
        'checklist_id',
        'talent_id',
        'role_id',
        'delegated_by',
    ];

    protected $casts = [
        'checklist_id' => 'integer',
        'talent_id' => 'integer',
        'role_id' => 'integer',
        'delegated_by' => 'integer',
    ];
}
