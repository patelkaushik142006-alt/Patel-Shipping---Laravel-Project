<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class branch_table extends Model
{
    public function users()
{
    return $this->hasMany(User::class);
}
}
