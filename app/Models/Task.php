<?php
namespace App\Models;

use App\Models\Project;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';
    protected $fillable = [
        'project_id',
        'name',
        'priority',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
