<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    protected $fillable = [
    'presence_id',
    'nama',
    'jabatan',
    'asal_instansi',
    'tanda_tangan',
];
public function presenceDetails()
    {
        return $this->hasMany(PresenceDetail::class);
    }
}
