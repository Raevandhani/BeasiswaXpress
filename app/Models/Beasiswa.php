<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model
{
    protected $table = "beasiswas";
    protected $fillable = [
        "name",
        "desc",
    ];

    public function applies()
    {
        return $this->hasMany(Apply::class, 'beasiswa_id');
    }
}
