<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class poli extends Model
{
    protected $table = 'Poli';

    protected $fillablel = [
        'nama_poli',
        'keterangan',
    ];

    public function doctors()
    {
        return $this->hasMany(User::class, 'id_poli');
    }
}
