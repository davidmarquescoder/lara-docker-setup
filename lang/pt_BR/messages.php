<?php

return [
    'authorization' => [
        'generic' => '#10000 - Oops, parece que você não tem autorização para prosseguir com essa ação.',
        'role' => [
            'unauthorized' => '#10001 - Oops, parece que você não tem autorização para prosseguir com essa ação.',
        ],
        'organization' => [
            'manage' => 'Só o proprietário e os administradores da empresa acessam as configurações da empresa.',
        ],
    ],

    'permissions' => [
        'view'   => '#20000 - Você não tem permissão para visualizar :model, verifique seu plano.',
        'create' => '#20001 - Você não tem permissão para criar :model, verifique seu plano.',
        'edit'   => '#20002 - Você não tem permissão para editar :model, verifique seu plano.',
        'delete' => '#20003 - Você não tem permissão para deletar :model, verifique seu plano.',
    ],

    'exception' => [
        
    ],

    'response' => [

    ],
];
