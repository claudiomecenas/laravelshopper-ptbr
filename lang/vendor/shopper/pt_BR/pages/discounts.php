<?php

declare(strict_types=1);

// return [

//     'menu' => 'Discounts',
//     'single' => 'discount',
//     'title' => 'Manage discounts and promotions',
//     'description' => 'Create & Manage discount and promotions codes that apply at checkout or customers orders.',

//     'empty_message' => 'No discount found...',
//     'search' => 'Search discount code',
//     'name_helptext' => 'Customers will enter this discount code at checkout.',
//     'percentage' => 'Percentage',
//     'percentage_description' => 'Discount applied in %',
//     'fixed_amount' => 'Fixed amount',
//     'fixed_amount_description' => 'Discount in whole numbers',
//     'configuration_description' => 'The discount code applies from the moment you press the publish button, and remains active if not modified.',
//     'condition_description' => 'The discount code applies to all products if not modified.',
//     'applies_to' => 'Applies To',
//     'entire_order' => 'Entire order',
//     'specific_products' => 'Specific products',
//     'select_products' => 'Select products',
//     'min_requirement' => 'Minimum requirements',
//     'none' => 'None',
//     'min_amount' => 'Minimum purchase amount (:currency)',
//     'min_value' => 'Min Required Value',
//     'applies_only_selected' => 'Applies only to selected products.',
//     'min_quantity' => 'Minimum quantity of items',
//     'customer_eligibility' => 'Customer eligibility',
//     'everyone' => 'Everyone',
//     'specific_customers' => 'Specific customers',
//     'select_customers' => 'Select customers',
//     'usage_limits' => 'Usage limits',
//     'usage_label' => 'Limit number of times this discount can be used in total',
//     'usage_label_description' => 'This limit applies to all customers, not individually.',
//     'usage_value' => 'Usage limit value',
//     'limit_one_per_user' => 'Limit to one use per customer',
//     'active_dates' => 'Active dates',
//     'active_dates_description' => 'The dates on which the discount will be available to users.',
//     'start_date' => 'Start date',
//     'choose_start_date' => 'Choose start date period',
//     'end_date' => 'End date',
//     'choose_end_date' => 'Choose end date',
//     'empty_code' => 'No information entered yet.',
//     'count_items' => ':count items',
//     'min_purchase' => 'Minimum purchase of',

//     'modals' => [
//         'stock_available' => ':stock available',
//         'add_products' => 'Add Products',
//         'add_selected_products' => 'Add Selected Products',
//         'search_product' => 'Search product by name',

//         'add_customers' => 'Add Customers',
//         'search_customer' => 'Search customer by name',
//         'add_selected_customers' => 'Add Selected Customers',

//         'remove' => [
//             'title' => 'Delete this code',
//             'description' => 'Are you sure you want to delete this code? All this data will be removed. This action cannot be undone.',
//             'success_message' => 'Remove discount code successfully!',
//         ],
//     ],

//     'active_today' => 'Active today',
//     'active_from_today' => 'Active from today',
//     'active_from' => 'Active from :date',
//     'active_date' => 'Active :date',
//     'active_from_to' => 'Active from :start to :end',
//     'one_per_customer' => 'one per customer',

//     'save' => 'Discount code :code save successfully!',
//     'total_use' => 'Redemptions',

// ];

return [

    'menu' => 'Descontos',
    'single' => 'desconto',
    'title' => 'Gerencie descontos e promoções',
    'description' => 'Crie e gerencie códigos de desconto e promoções que serão aplicados no checkout ou nos pedidos dos clientes.',

    'empty_message' => 'Nenhum desconto encontrado...',
    'search' => 'Buscar código de desconto',

    'name_helptext' => 'Os clientes informarão este código no checkout.',

    'percentage' => 'Percentual',
    'percentage_description' => 'Desconto aplicado em %',

    'fixed_amount' => 'Valor fixo',
    'fixed_amount_description' => 'Desconto em valor monetário',

    'configuration_description' => 'O código de desconto será aplicado a partir do momento em que você publicá-lo e permanecerá ativo até que seja modificado.',
    'condition_description' => 'O código de desconto será aplicado a todos os produtos, caso nenhuma condição seja definida.',

    'applies_to' => 'Aplica-se a',
    'entire_order' => 'Pedido completo',
    'specific_products' => 'Produtos específicos',
    'select_products' => 'Selecionar produtos',

    'min_requirement' => 'Requisitos mínimos',
    'none' => 'Nenhum',
    'min_amount' => 'Valor mínimo de compra (:currency)',
    'min_value' => 'Valor mínimo exigido',
    'applies_only_selected' => 'Aplica-se apenas aos produtos selecionados.',
    'min_quantity' => 'Quantidade mínima de itens',

    'customer_eligibility' => 'Elegibilidade do cliente',
    'everyone' => 'Todos',
    'specific_customers' => 'Clientes específicos',
    'select_customers' => 'Selecionar clientes',

    'usage_limits' => 'Limites de uso',
    'usage_label' => 'Limitar o número total de utilizações deste desconto',
    'usage_label_description' => 'Este limite se aplica a todos os clientes, não individualmente.',
    'usage_value' => 'Valor do limite de uso',
    'limit_one_per_user' => 'Limitar a um uso por cliente',

    'active_dates' => 'Datas ativas',
    'active_dates_description' => 'Período em que o desconto estará disponível para os clientes.',
    'start_date' => 'Data de início',
    'choose_start_date' => 'Escolher data de início',
    'end_date' => 'Data de término',
    'choose_end_date' => 'Escolher data de término',

    'empty_code' => 'Nenhuma informação inserida ainda.',
    'count_items' => ':count itens',
    'min_purchase' => 'Compra mínima de',

    'modals' => [
        'stock_available' => ':stock disponíveis',
        'add_products' => 'Adicionar produtos',
        'add_selected_products' => 'Adicionar produtos selecionados',
        'search_product' => 'Buscar produto pelo nome',

        'add_customers' => 'Adicionar clientes',
        'search_customer' => 'Buscar cliente pelo nome',
        'add_selected_customers' => 'Adicionar clientes selecionados',

        'remove' => [
            'title' => 'Excluir este código',
            'description' => 'Tem certeza de que deseja excluir este código? Todos os dados serão removidos permanentemente. Esta ação não pode ser desfeita.',
            'success_message' => 'Código de desconto removido com sucesso!',
        ],
    ],

    'active_today' => 'Ativo hoje',
    'active_from_today' => 'Ativo a partir de hoje',
    'active_from' => 'Ativo a partir de :date',
    'active_date' => 'Ativo em :date',
    'active_from_to' => 'Ativo de :start até :end',

    'one_per_customer' => 'um por cliente',
    'save' => 'Código de desconto :code salvo com sucesso!',
    'total_use' => 'Utilizações',

];
