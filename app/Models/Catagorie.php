<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catagorie extends Model
{
    use HasFactory;
        public function Catagorie()
{
    return $this->hasMany(Transaction::class);
}
}
