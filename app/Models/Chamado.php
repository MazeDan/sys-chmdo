<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chamado extends Model
{
    protected $fillable = [
    'titulo',
    'descricao',
    'setor',
    'patrimonio',
    'status',
        'tecnico_id',

];

public function comments()
{
    return $this->hasMany(ChamadoComment::class);
}

public function tecnico()
{
    return $this->belongsTo(User::class, 'tecnico_id');
}

}
