<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class ChamadoComment extends Model
{
    public function ticket()
{
    return $this->belongsTo(Chamado::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}

}
