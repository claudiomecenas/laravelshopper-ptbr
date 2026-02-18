<?php

declare(strict_types=1);

// return [

//     'menu' => 'Orders',
//     'single' => 'order',
//     'title' => 'Manage customers orders',
//     'show_title' => 'Detail Order ~ :number',
//     'content' => 'When customers place orders, this is where all the processing will be done, the management of refunds and the tracking of their order.',
//     'total_price_description' => 'This price does not include applicable taxes on the product or on the customer.',

//     'no_shipping_method' => "This order don't have a shipping method",
//     'read_about_shipping' => 'Read more about shipping',
//     'no_payment_method' => "This order don't have a payment method",
//     'read_about_payment' => 'Read more about payment method',
//     'payment_actions' => 'Payment actions',
//     'send_invoice' => 'Send invoice',
//     'private_notes' => 'Private notes',
//     'customer_date' => 'Customer since :date',
//     'customer_orders' => 'has already placed :number order(s)',
//     'customer_infos' => 'Contact Information',
//     'customer_infos_empty' => 'No information available for this customer',
//     'no_customer' => 'Client inconnu',

//     'modals' => [
//         'archived_number' => 'Archived order :number',
//         'archived_notice' => 'Are you sure you want to archived this order? This action will change the income you have earned so far in your store.',
//     ],

//     'notifications' => [
//         'archived' => 'The orders has successfully archived !',
//         'cancelled' => 'The order has successfully cancelled !',
//         'note_added' => 'Your note has been added to this order.',
//         'registered' => 'The order has successfully registered !',
//         'paid' => 'The order is marked as paid !',
//         'completed' => 'The order is marked as completed !',
//     ],

// ];

return [
    'menu' => 'Pedidos',
    'single' => 'pedido',
    'title' => 'Gerenciar pedidos dos clientes',
    'show_title' => 'Detalhes do Pedido ~ :number',

    'content' => 'Quando os clientes fazem pedidos, é aqui que todo o processamento será realizado, incluindo gerenciamento de reembolsos e acompanhamento do pedido.',

    'total_price_description' => 'Este valor não inclui impostos aplicáveis ao produto ou ao cliente.',

    'no_shipping_method' => 'Este pedido não possui método de envio.',
    'read_about_shipping' => 'Saiba mais sobre envio',

    'no_payment_method' => 'Este pedido não possui método de pagamento.',
    'read_about_payment' => 'Saiba mais sobre método de pagamento',

    'payment_actions' => 'Ações de pagamento',
    'send_invoice' => 'Enviar fatura',
    'private_notes' => 'Notas privadas',

    'customer_date' => 'Cliente desde :date',
    'customer_orders' => 'já realizou :number pedido(s)',
    'customer_infos' => 'Informações de contato',
    'customer_infos_empty' => 'Nenhuma informação disponível para este cliente',

    'no_customer' => 'Cliente desconhecido',

    'modals' => [
        'archived_number' => 'Pedido :number arquivado',
        'archived_notice' => 'Tem certeza de que deseja arquivar este pedido? Esta ação alterará a receita acumulada da sua loja.',
    ],

    'notifications' => [
        'archived' => 'O pedido foi arquivado com sucesso!',
        'cancelled' => 'O pedido foi cancelado com sucesso!',
        'note_added' => 'Sua nota foi adicionada a este pedido.',
        'registered' => 'O pedido foi registrado com sucesso!',
        'paid' => 'O pedido foi marcado como pago!',
        'completed' => 'O pedido foi marcado como concluído!',
    ],
];
