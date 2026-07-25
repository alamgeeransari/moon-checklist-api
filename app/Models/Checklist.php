<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Checklist extends Model
{
    use SoftDeletes;
    protected $connection = 'mysql_checklists';

    protected $table = 'checklists';

    protected $fillable = [
        'project_id',
        'task_id',
        'version',
        'release_type',
        'bug_type',
        'remarks',
    ];

    protected $casts = [
        'project_id' => 'integer',
        'task_id' => 'integer',
    ];
}
