<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Personal Information
            $table->string('full_name')->nullable()->after('name');
            $table->string('social_name')->nullable()->after('full_name');
            $table->string('cpf', 14)->nullable()->after('social_name');
            $table->date('birth_date')->nullable()->after('cpf');
            $table->string('rg_number')->nullable()->after('birth_date');
            $table->string('phone')->nullable()->after('rg_number');
            
            // Address Information
            $table->string('cep', 9)->nullable()->after('phone');
            $table->string('state')->nullable()->after('cep');
            $table->string('city')->nullable()->after('state');
            $table->string('neighborhood')->nullable()->after('city');
            $table->string('street')->nullable()->after('neighborhood');
            $table->string('street_number')->nullable()->after('street');
            $table->string('complement')->nullable()->after('street_number');
            $table->string('identity_territory')->nullable()->after('complement');
            
            // University Information
            $table->string('university')->nullable()->after('identity_territory');
            $table->string('course')->nullable()->after('university');
            $table->enum('university_function', ['servidor', 'estudante', 'professor', 'sociedade'])->nullable()->after('course');
            $table->enum('education_level', [
                'sem_instrucao_fundamental_incompleto',
                'fundamental_completo_medio_incompleto',
                'medio_completo_superior_incompleto',
                'superior_completo',
                'pos_graduacao_completo',
                'mestrado_completo',
                'doutorado_completo',
                'mba'
            ])->nullable()->after('university_function');
            
            // Socioeconomic Information
            $table->enum('gender', [
                'mulher_cisgenero',
                'homem_cisgenero',
                'mulher_transgenero',
                'homem_transgenero',
                'pessoa_nao_binaria',
                'nao_informar'
            ])->nullable()->after('education_level');
            
            $table->enum('race_ethnicity', [
                'branca',
                'preta',
                'parda',
                'indigena',
                'amarela'
            ])->nullable()->after('gender');
            
            $table->boolean('has_disability')->nullable()->after('race_ethnicity');
            $table->enum('disability_type', [
                'auditiva',
                'fisica',
                'intelectual',
                'multipla',
                'visual',
                'outro'
            ])->nullable()->after('has_disability');
            $table->string('other_disability_type')->nullable()->after('disability_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'full_name', 'social_name', 'cpf', 'birth_date', 'rg_number', 'phone',
                'cep', 'state', 'city', 'neighborhood', 'street', 'street_number', 'complement', 'identity_territory',
                'university', 'course', 'university_function', 'education_level',
                'gender', 'race_ethnicity', 'has_disability', 'disability_type', 'other_disability_type'
            ]);
        });
    }
};
