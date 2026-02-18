<?php

declare(strict_types=1);

// return [

//     'menu' => 'Customers',
//     'single' => 'customer',
//     'title' => 'Manage customer orders & details',
//     'content' => 'This is where you can manage your customer information and view their purchase history.',

//     'overview' => 'Profile overview',
//     'overview_description' => 'Use a permanent address where customer can receive mail.',
//     'security_title' => 'Security',
//     'security_description' => 'Enter a random password that this user will use to login to his account.',
//     'address_title' => 'Address',
//     'address_description' => 'The primary address of this customer. This address will defined as default shipping address.',
//     'notification_title' => 'Notifications',
//     'notification_description' => 'Inform your customers about their account.',
//     'marketing_email' => 'Customer agreed to receive marketing emails.',
//     'marketing_description' => 'You should ask your customers for permission before you subscribe them to your marketing emails if you got one.',
//     'send_credentials' => 'Send customer credentials.',
//     'credential_description' => 'An email will be sent to this customer with these connection credentials.',

//     'period' => 'Customer for :period',

//     'modal' => [
//         'title' => 'Archived this customer',
//         'description' => 'Are you sure you want to deactivate this customer? All of his data (orders & addresses) will be permanently removed from your store forever. This action cannot be undone.',
//         'success_message' => 'You have successfully archived this customer, it\'s no longer available in your customer list.',
//     ],

//     'profile' => [
//         'title' => 'Profile',
//         'description' => 'All your customer\'s public information can be found here.',
//         'account' => 'Account',
//         'account_description' => 'Manage how information is used on the customer account.',
//         'marketing' => 'Email Marketing',
//         'two_factor' => 'Two-Factor Authentication',
//     ],

//     'addresses' => [
//         'title' => 'Addresses',
//         'shipping' => 'Shipping Address',
//         'billing' => 'Billing Address',
//         'default' => 'Default address',
//         'customer' => 'Customer addresses',
//         'empty_text' => 'This customer does not yet have a delivery or billing address.',
//     ],

//     'orders' => [
//         'placed' => 'Order Placed',
//         'total' => 'Total',
//         'ship_to' => 'Ship To',
//         'order_number' => 'Order :number',
//         'details' => 'Order Details',
//         'items' => 'Order items',
//         'view' => 'View order',
//         'empty_text' => 'No orders found...',
//         'no_shipping' => 'No shipping method',
//         'estimated' => 'Shipping date',
//     ],

//     'anonymize' => [
//         'action' => 'Anonymize customer',
//         'title' => 'Anonymize this customer',
//         'description' => 'This action will permanently anonymize all personal data for this customer (name, email, phone, addresses). Order history will be preserved for accounting purposes. This action cannot be undone.',
//         'confirm' => 'Yes, anonymize',
//         'success' => 'Customer has been successfully anonymized.',
//         'first_name' => 'Deleted',
//         'last_name' => 'Customer',
//     ],

// ];

return [

    'menu' => 'Clientes',
    'single' => 'cliente',
    'title' => 'Gerencie pedidos e informações dos clientes',
    'content' => 'Aqui você pode gerenciar as informações dos seus clientes e visualizar o histórico de compras.',

    'overview' => 'Visão geral do perfil',
    'overview_description' => 'Use um endereço permanente onde o cliente possa receber correspondências.',

    'security_title' => 'Segurança',
    'security_description' => 'Defina uma senha segura que este usuário utilizará para acessar a conta.',

    'address_title' => 'Endereço',
    'address_description' => 'O endereço principal deste cliente. Será definido como endereço de entrega padrão.',

    'notification_title' => 'Notificações',
    'notification_description' => 'Informe seus clientes sobre atualizações na conta.',

    'marketing_email' => 'O cliente concordou em receber e-mails de marketing.',
    'marketing_description' => 'Você deve obter permissão do cliente antes de incluí-lo em campanhas de e-mail marketing.',

    'send_credentials' => 'Enviar credenciais ao cliente.',
    'credential_description' => 'Um e-mail será enviado ao cliente com as credenciais de acesso.',

    'period' => 'Cliente há :period',

    'modal' => [
        'title' => 'Arquivar este cliente',
        'description' => 'Tem certeza de que deseja desativar este cliente? Todos os dados (pedidos e endereços) serão permanentemente removidos da sua loja. Esta ação não pode ser desfeita.',
        'success_message' => 'Cliente arquivado com sucesso. Ele não estará mais disponível na lista de clientes.',
    ],

    'profile' => [
        'title' => 'Perfil',
        'description' => 'Todas as informações públicas do cliente podem ser encontradas aqui.',
        'account' => 'Conta',
        'account_description' => 'Gerencie como as informações são utilizadas na conta do cliente.',
        'marketing' => 'E-mail Marketing',
        'two_factor' => 'Autenticação em Dois Fatores',
    ],

    'addresses' => [
        'title' => 'Endereços',
        'shipping' => 'Endereço de Entrega',
        'billing' => 'Endereço de Cobrança',
        'default' => 'Endereço padrão',
        'customer' => 'Endereços do cliente',
        'empty_text' => 'Este cliente ainda não possui endereço de entrega ou cobrança.',
    ],

    'orders' => [
        'placed' => 'Pedido realizado',
        'total' => 'Total',
        'ship_to' => 'Enviar para',
        'order_number' => 'Pedido :number',
        'details' => 'Detalhes do pedido',
        'items' => 'Itens do pedido',
        'view' => 'Visualizar pedido',
        'empty_text' => 'Nenhum pedido encontrado...',
        'no_shipping' => 'Sem método de entrega',
        'estimated' => 'Data de envio',
    ],

    'anonymize' => [
        'action' => 'Anonimizar cliente',
        'title' => 'Anonimizar este cliente',
        'description' => 'Esta ação irá anonimizar permanentemente todos os dados pessoais deste cliente (nome, e-mail, telefone, endereços). O histórico de pedidos será preservado para fins contábeis. Esta ação não pode ser desfeita.',
        'confirm' => 'Sim, anonimizar',
        'success' => 'Cliente anonimizado com sucesso.',
        'first_name' => 'Excluído',
        'last_name' => 'Cliente',
    ],

];
