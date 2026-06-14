<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TblTree extends Model
{
    protected $table = 'tbl_tree';

    protected $fillable = [
        'parent_id',
        'name',
        'full_path',
    ];

    public function children()
    {
        return $this->hasMany(TblTree::class, 'parent_id');
    }

    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
