<?php

namespace App\Constants;

class UserMetadata
{
    /**
     * Bahia Identity Territories
     */
    public const IDENTITY_TERRITORIES = [
        '1' => 'IRECÊ',
        '2' => 'VELHO CHICO',
        '3' => 'CHAPADA DIAMANTINA',
        '4' => 'SISAL',
        '5' => 'LITORAL SUL',
        '6' => 'BAIXO SUL',
        '7' => 'EXTREMO SUL',
        '8' => 'ITAPETINGA',
        '9' => 'VALE DO JIQUIRIÇÁ',
        '10' => 'SERTÃO DO SÃO FRANCISCO',
        '11' => 'BACIA DO RIO GRANDE',
        '12' => 'BACIA DA PARAMIRIM',
        '13' => 'SERTÃO PRODUTIVO',
        '14' => 'PIEMONTE DO PARAGUAÇU',
        '15' => 'BACIA DO JACUÍPE',
        '16' => 'PIEMONTE DA DIAMANTINA',
        '17' => 'SEMI-ÁRIDO NORDESTE II',
        '18' => 'AGRESTE DE ALAGOINHAS / LITORAL NORTE',
        '19' => 'PORTAL DO SERTÃO',
        '20' => 'VITÓRIA DA CONQUISTA',
        '21' => 'RECÔNCAVO',
        '22' => 'MÉDIO RIO DAS CONTAS',
        '23' => 'BACIA DO RIO CORRENTE',
        '24' => 'ITAPARICA',
        '25' => 'PIEMONTE NORTE DO ITAPICURU',
        '26' => 'METROPOLITANA DE SALVADOR',
    ];

    /**
     * Universities in Bahia
     */
    public const UNIVERSITIES = [
        'ufba' => 'Universidade Federal da Bahia (UFBA)',
        'ufob' => 'Universidade Federal do Oeste da Bahia (UFOB)',
        'ufrb' => 'Universidade Federal do Recôncavo da Bahia (UFRB)',
        'ufsb' => 'Universidade Federal do Sul da Bahia (UFSB)',
        'unilab' => 'Universidade Federal da Lusofonia Afro-Brasileira (Unilab)',
        'uneb' => 'Universidade do Estado da Bahia (UNEB)',
        'uefs' => 'Universidade Estadual de Feira de Santana (UEFS)',
        'uesc' => 'Universidade Estadual de Santa Cruz (UESC)',
        'uesb' => 'Universidade Estadual do Sudoeste da Bahia (UESB)',
        'outra' => 'Outra',
    ];

    /**
     * University Functions
     */
    public const UNIVERSITY_FUNCTIONS = [
        'servidor' => 'Servidor',
        'estudante' => 'Estudante',
        'professor' => 'Professor',
        'sociedade' => 'Sociedade',
    ];

    /**
     * Education Levels
     */
    public const EDUCATION_LEVELS = [
        'sem_instrucao_fundamental_incompleto' => 'Sem instrução ou fundamental incompleto',
        'fundamental_completo_medio_incompleto' => 'Fundamental completo ou médio incompleto',
        'medio_completo_superior_incompleto' => 'Médio completo ou superior incompleto',
        'superior_completo' => 'Superior completo',
        'pos_graduacao_completo' => 'Pós-graduação completo',
        'mestrado_completo' => 'Mestrado completo',
        'doutorado_completo' => 'Doutorado completo',
        'mba' => 'MBA',
    ];

    /**
     * Gender Options
     */
    public const GENDERS = [
        'mulher_cisgenero' => 'Mulher Cisgênero',
        'homem_cisgenero' => 'Homem Cisgênero',
        'mulher_transgenero' => 'Mulher Transgênero',
        'homem_transgenero' => 'Homem Transgênero',
        'pessoa_nao_binaria' => 'Pessoa não binária',
        'nao_informar' => 'Não informar',
    ];

    /**
     * Race/Ethnicity Options
     */
    public const RACE_ETHNICITIES = [
        'branca' => 'Branca',
        'preta' => 'Preta',
        'parda' => 'Parda',
        'indigena' => 'Indígena',
        'amarela' => 'Amarela',
    ];

    /**
     * Disability Types
     */
    public const DISABILITY_TYPES = [
        'auditiva' => 'Auditiva',
        'fisica' => 'Física',
        'intelectual' => 'Intelectual',
        'multipla' => 'Múltipla',
        'visual' => 'Visual',
        'outro' => 'Outro tipo',
    ];

    /**
     * Brazilian States
     */
    public const STATES = [
        'AC' => 'Acre',
        'AL' => 'Alagoas',
        'AP' => 'Amapá',
        'AM' => 'Amazonas',
        'BA' => 'Bahia',
        'CE' => 'Ceará',
        'DF' => 'Distrito Federal',
        'ES' => 'Espírito Santo',
        'GO' => 'Goiás',
        'MA' => 'Maranhão',
        'MT' => 'Mato Grosso',
        'MS' => 'Mato Grosso do Sul',
        'MG' => 'Minas Gerais',
        'PA' => 'Pará',
        'PB' => 'Paraíba',
        'PR' => 'Paraná',
        'PE' => 'Pernambuco',
        'PI' => 'Piauí',
        'RJ' => 'Rio de Janeiro',
        'RN' => 'Rio Grande do Norte',
        'RS' => 'Rio Grande do Sul',
        'RO' => 'Rondônia',
        'RR' => 'Roraima',
        'SC' => 'Santa Catarina',
        'SP' => 'São Paulo',
        'SE' => 'Sergipe',
        'TO' => 'Tocantins',
    ];
}
