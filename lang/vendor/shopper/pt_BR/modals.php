<?php

declare(strict_types=1);

// return [

//     'permissions' => [
//         'new' => 'New permission',
//         'new_description' => 'Add a new permission and directly assign to this role',
//         'labels' => [
//             'name' => 'Permission name (in lowercase)',
//         ],
//     ],

//     'roles' => [
//         'new' => 'Add new role',
//         'new_description' => 'Add a new role and assign permissions for administrators.',
//         'labels' => [
//             'name' => 'Name (in lowercase)',
//         ],
//         'confirm_delete_msg' => 'Are you sure you want to remove this role? All users who had this role will no longer be able to access the actions given by this role',
//     ],

//     'attributes' => [
//         'new_value' => 'Add new value for :attribute',
//         'key_description' => 'The key will be used for the values in storage for the forms (option, radio, etc.). Must be in slug format',
//         'update_value' => 'Update value for :name',
//     ],

//     'inventories' => [
//         'confirm_delete_msg' => 'Are you sure you want to delete this inventory? All this data will be removed. This action cannot be undone',
//     ],

// ];

return [

    'permissions' => [
        'new' => 'Nova permissão',
        'new_description' => 'Adicione uma nova permissão e atribua-a diretamente a esta função.',
        'labels' => [
            'name' => 'Nome da permissão (em minúsculas)',
        ],
    ],

    'roles' => [
        'new' => 'Adicionar nova função',
        'new_description' => 'Adicione uma nova função e atribua permissões aos administradores.',
        'labels' => [
            'name' => 'Nome (em minúsculas)',
        ],
        'confirm_delete_msg' => 'Tem certeza de que deseja remover esta função? Todos os usuários que possuem essa função perderão o acesso às ações associadas a ela.',
    ],

    'attributes' => [
        'new_value' => 'Adicionar novo valor para :attribute',
        'key_description' => 'A chave será utilizada para armazenar os valores nos formulários (select, radio, etc.). Deve estar no formato slug.',
        'update_value' => 'Atualizar valor de :name',
    ],

    'inventories' => [
        'confirm_delete_msg' => 'Tem certeza de que deseja excluir este inventário? Todos os dados serão removidos. Esta ação não pode ser desfeita.',
    ],

];

