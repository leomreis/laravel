<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->enum('tipo_pessoa', ['F', 'J'])->default('F')->after('nome');
            $table->string('cpf_cnpj', 18)->nullable()->after('tipo_pessoa');
            $table->string('telefone2', 20)->nullable()->after('telefone');
            $table->string('cep', 9)->nullable()->after('telefone2');
            $table->string('logradouro', 255)->nullable()->after('cep');
            $table->string('numero', 10)->nullable()->after('logradouro');
            $table->string('complemento', 100)->nullable()->after('numero');
            $table->string('bairro', 100)->nullable()->after('complemento');
            $table->string('cidade', 100)->nullable()->after('bairro');
            $table->string('estado', 2)->nullable()->after('cidade');
            $table->text('observacao')->nullable()->after('estado');
        });
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_pessoa', 'cpf_cnpj', 'telefone2',
                'cep', 'logradouro', 'numero', 'complemento',
                'bairro', 'cidade', 'estado', 'observacao',
            ]);
        });
    }
};
