<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'tipo_pessoa',
        'cpf_cnpj',
        'email',
        'telefone',
        'telefone2',
        'cep',
        'logradouro',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'observacao',
    ];

    public function vendas()
    {
        return $this->hasMany(Venda::class);
    }
}
