<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apply extends Model
{
    protected $table = "applies";
    protected $fillable = [
        "name",
        "email",
        "no_hp",
        "semester",
        "ipk",
        "beasiswa_id",
        "cert",
        "status",
    ];

    public function beasiswa()
    {
        return $this->belongsTo(Beasiswa::class);
    }
}
