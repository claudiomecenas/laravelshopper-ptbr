<?php

declare(strict_types=1);

// return [

//     'menu' => 'Products',
//     'single' => 'product',
//     'title' => 'Manage Catalog',
//     'content' => 'Get closer to your first sale by adding and manage products.',
//     'about_pricing' => 'About pricing display',
//     'about_pricing_content' => 'All prices are in cents by default. To save 10€ (or 10$) you must enter 1000 cents for the currency formatting to be correct.',

//     'amount_price_help_text' => 'Purchase price, before discounts.',
//     'compare_price_help_text' => 'Recommended sell price, for comparison with purchase price. This price is more often higher',
//     'cost_per_items_help_text' => 'The original manufacturing price. Customers won\'t see it',
//     'safety_security_help_text' => 'The safety stock is the limit stock for your products which alerts you if the product stock will soon be out of stock.',
//     'quantity_inventory' => 'Quantity Inventory',
//     'manage_inventories' => 'Manage Inventories',
//     'inventory_name' => 'Inventory name',
//     'product_can_returned' => 'This product can be returned',
//     'product_can_returned_help_text' => 'Users have the option of returning this product if there is a problem or dissatisfaction.',
//     'product_shipped' => 'This product will be shipped',
//     'product_shipped_help_text' => 'Reassure to fill in the information concerning the shipment of the product.',
//     'general' => 'Product information',
//     'status' => 'Product availability',
//     'featured_help_text' => 'This product will be marked as featured.',
//     'visible_help_text' => 'This product will be hidden from all sales channels.',
//     'availability_description' => 'Specify a publication date so that your product are scheduled on your store.',
//     'type' => 'Product type',
//     'product_type' => 'Set as default product type',
//     'product_type_helpText' => 'This configuration will be saved for the next products you create.',
//     'product_associations' => 'Associations',
//     'related_products' => 'Related Products',
//     'quantity_available' => 'Quantity Available',
//     'current_qty_inventory' => 'Current quantity on this inventory',
//     'stock_inventory_heading' => 'Stock & Inventory',
//     'stock_inventory_description' => 'Configure the inventory and stock for this :item',
//     'files_helpText' => 'Add the files that will be downloadable with the purchase of this product.',
//     'images_helpText' => 'Add images to your product.',
//     'variant_images_helpText' => 'Add images to your variant.',
//     'thumbnail_helpText' => 'Used to represent your product during checkout, social sharing and more.',
//     'weight_dimension' => 'Weight and Dimension',
//     'weight_dimension_help_text' => 'Used to calculate shipping charges during checkout and to label prices during order processing.',
//     'external_id_description' => 'The original identifier of your product from the external supplier',
//     'allow_backorder' => 'Allow backorder',

//     'modals' => [
//         'title' => 'Delete this :item',
//         'message' => 'Are you sure you want to delete this product? All information associated with this product will be deleted.',

//         'variants' => [
//             'title' => 'Stock management for this variant',
//             'select' => 'Select inventory',
//             'add' => 'Add new variant',
//             'options' => [
//                 'title' => 'Variant attributes',
//                 'description' => 'Select attribute options for this variant.',
//             ],
//         ],
//     ],

//     'variants' => [
//         'menu' => 'Variants',
//         'single' => 'variant',
//         'title' => 'Products variations',
//         'description' => 'All variations of your product. The variations can each have their stock and price.',
//         'add' => 'Add variant',
//         'generate' => 'Generate variants',
//         'generate_description' => 'Your products are generated according to the attributes you have selected',
//         'variant_title' => 'Variants ~ :name',
//         'empty' => 'No variant found',
//         'search_label' => 'Search variant',
//         'search_placeholder' => 'Search product variant',
//         'variant_information' => 'Variant information',
//     ],

//     'reviews' => [
//         'single' => 'review',
//         'title' => 'Customers reviews',
//         'description' => 'This is where you will see the reviews of your customers and the ratings given to your products.',
//         'view' => 'Reviews for :product',
//         'published' => 'Published',
//         'pending' => 'Pending',
//         'approved' => 'Approved Review',
//         'is_recommended' => 'Recommended Review',
//         'approved_status' => 'Approved status',
//         'approved_message' => 'Review approved status updated!',

//         'subtitle' => 'Review for this product.',
//         'reviewer' => 'Reviewer',
//         'review' => 'Review',
//         'review_content' => 'Content',
//         'status' => 'Status',
//         'rating' => 'Rating',
//         'star' => 'star',
//         'stars' => 'stars',

//         'modal' => [
//             'title' => 'Delete Review',
//             'description' => 'Are you sure you want to delete this review? This review will can\'t be recover no more.',
//             'success_message' => 'Review removed successfully!',
//         ],
//     ],

//     'attributes' => [
//         'title' => 'Product Attributes',
//         'description' => 'All the attributes associated with this product.',
//         'choose' => 'Choose attributes',
//         'empty_title' => 'No enabled Attributes',
//         'empty_values' => 'The attributes associated with this product are listed here.',

//         'session' => [
//             'delete' => 'Attribute removed',
//             'delete_message' => 'You have successfully removed this attribute to product!',
//             'delete_value' => 'Attribute value removed',
//             'delete_value_message' => 'You have successfully removed the value of this attribute!',
//             'added' => 'Attribute Added',
//             'added_message' => 'You have successfully added attributes to this product!',
//         ],
//     ],

//     'inventory' => [
//         'title' => 'Inventory attributes',
//         'description' => 'Fields related to stock management in your store.',
//         'stock_title' => 'Stock management',
//         'stock_description' => 'Stock management in your different inventories.',
//         'empty' => 'No adjustments made to inventory.',
//         'movement' => 'Quantity Movement',
//         'initial' => 'Initial inventory',
//         'add' => 'Manually added',
//         'remove' => 'Manually removed',
//     ],

//     'shipping' => [
//         'description' => 'Product information about return product or define if product can be shipping to the customer.',
//         'package_dimension' => 'Package dimension',
//         'package_dimension_description' => 'Charge additional shipping costs based on packet dimensions covered here.',
//     ],

//     'related' => [
//         'title' => 'Similar Products',
//         'description' => 'All products that can be identified as similar or complementary to your product.',
//         'empty' => 'No similar products found',
//         'add_content' => 'Start by adding a related product to your product.',

//         'modal' => [
//             'title' => 'Add Similar Products',
//             'search' => 'Search product',
//             'search_placeholder' => 'Search product by name',
//             'action' => 'Add Selected Products',
//             'success_message' => 'Selected product(s) added',
//             'no_results' => 'No products found',
//         ],
//     ],

//     'notifications' => [
//         'files_update' => 'Product files updated!',
//         'media_update' => 'Product media updated!',
//         'replicated' => 'Product replicated!',
//         'stock_update' => 'Product Stock successfully updated!',
//         'seo_update' => 'Product SEO successfully updated!',
//         'shipping_update' => 'Product shipping successfully updated!',
//         'variation_generate' => 'Product Variants successfully saved',
//         'variation_create' => 'Product variant successfully added!',
//         'variation_delete' => 'The variant has successfully removed!',
//         'variation_update' => 'Variant successfully updated!',
//         'related_added' => 'The product has successfully added to the related products!',
//         'remove_related' => 'The product has successfully removed from the related products!',
//         'manage_pricing' => 'Your product pricing has been updated!',
//         'variant_already_exists' => 'This variant already exists!',
//     ],

//     'pricing' => [
//         'title' => 'Product pricing',
//         'description' => 'The different prices associated with your product. This depends on the currencies you have in your store.',
//         'add' => 'Add new price',
//         'empty' => 'No product pricing added',
//     ],

// ];

return [

    'menu' => 'Produtos',
    'single' => 'produto',
    'title' => 'Gerenciar Catálogo',
    'content' => 'Aproxime-se da sua primeira venda adicionando e gerenciando produtos.',

    'about_pricing' => 'Sobre a exibição de preços',
    'about_pricing_content' => 'Todos os preços são armazenados em centavos por padrão. Para salvar 10€ (ou 10$), você deve inserir 1000 centavos para que a formatação da moeda esteja correta.',

    'amount_price_help_text' => 'Preço de venda, antes de descontos.',
    'compare_price_help_text' => 'Preço sugerido para comparação com o preço de venda. Geralmente é mais alto.',
    'cost_per_items_help_text' => 'Custo original de fabricação. Os clientes não verão este valor.',

    'safety_security_help_text' => 'O estoque de segurança é o limite mínimo que alertará quando o produto estiver prestes a esgotar.',

    'quantity_inventory' => 'Quantidade em Estoque',
    'manage_inventories' => 'Gerenciar Estoques',
    'inventory_name' => 'Nome do estoque',

    'product_can_returned' => 'Este produto pode ser devolvido',
    'product_can_returned_help_text' => 'Os usuários poderão solicitar devolução em caso de problema ou insatisfação.',

    'product_shipped' => 'Este produto será enviado',
    'product_shipped_help_text' => 'Preencha as informações relacionadas ao envio do produto.',

    'general' => 'Informações do Produto',
    'status' => 'Disponibilidade do Produto',

    'featured_help_text' => 'Este produto será marcado como destaque.',
    'visible_help_text' => 'Este produto ficará oculto em todos os canais de venda.',

    'availability_description' => 'Defina uma data de publicação para agendar a disponibilidade do produto na loja.',

    'type' => 'Tipo de produto',
    'product_type' => 'Definir como tipo padrão',
    'product_type_helpText' => 'Essa configuração será salva para os próximos produtos criados.',

    'product_associations' => 'Associações',
    'related_products' => 'Produtos Relacionados',

    'quantity_available' => 'Quantidade Disponível',
    'current_qty_inventory' => 'Quantidade atual neste estoque',

    'stock_inventory_heading' => 'Estoque & Inventário',
    'stock_inventory_description' => 'Configure o inventário e o estoque deste :item',

    'files_helpText' => 'Adicione arquivos que poderão ser baixados após a compra deste produto.',
    'images_helpText' => 'Adicione imagens ao seu produto.',
    'variant_images_helpText' => 'Adicione imagens à sua variação.',
    'thumbnail_helpText' => 'Usado para representar o produto no checkout, compartilhamentos sociais e outros locais.',

    'weight_dimension' => 'Peso e Dimensões',
    'weight_dimension_help_text' => 'Usado para calcular o frete no checkout e exibir informações no processamento do pedido.',

    'external_id_description' => 'Identificador original do produto no fornecedor externo',

    'allow_backorder' => 'Permitir venda sem estoque',

    'modals' => [
        'title' => 'Excluir este :item',
        'message' => 'Tem certeza de que deseja excluir este produto? Todas as informações associadas serão removidas.',
        'variants' => [
            'title' => 'Gerenciamento de estoque desta variação',
            'select' => 'Selecionar estoque',
            'add' => 'Adicionar nova variação',
            'options' => [
                'title' => 'Atributos da variação',
                'description' => 'Selecione as opções de atributos para esta variação.',
            ],
        ],
    ],

    'variants' => [
        'menu' => 'Variações',
        'single' => 'variação',
        'title' => 'Variações do Produto',
        'description' => 'Todas as variações do produto. Cada variação pode ter seu próprio estoque e preço.',
        'add' => 'Adicionar variação',
        'generate' => 'Gerar variações',
        'generate_description' => 'As variações serão geradas com base nos atributos selecionados.',
        'variant_title' => 'Variações ~ :name',
        'empty' => 'Nenhuma variação encontrada',
        'search_label' => 'Buscar variação',
        'search_placeholder' => 'Buscar variação do produto',
        'variant_information' => 'Informações da variação',
    ],

    'reviews' => [
        'single' => 'avaliação',
        'title' => 'Avaliações dos Clientes',
        'description' => 'Aqui você verá as avaliações e notas dadas aos seus produtos.',
        'view' => 'Avaliações de :product',
        'published' => 'Publicada',
        'pending' => 'Pendente',
        'approved' => 'Avaliação aprovada',
        'is_recommended' => 'Avaliação recomendada',
        'approved_status' => 'Status de aprovação',
        'approved_message' => 'Status da avaliação atualizado!',
        'subtitle' => 'Avaliação deste produto.',
        'reviewer' => 'Autor',
        'review' => 'Avaliação',
        'review_content' => 'Conteúdo',
        'status' => 'Status',
        'rating' => 'Nota',
        'star' => 'estrela',
        'stars' => 'estrelas',
        'modal' => [
            'title' => 'Excluir Avaliação',
            'description' => 'Tem certeza de que deseja excluir esta avaliação? Esta ação não poderá ser desfeita.',
            'success_message' => 'Avaliação removida com sucesso!',
        ],
    ],

    'attributes' => [
        'title' => 'Atributos do Produto',
        'description' => 'Todos os atributos associados a este produto.',
        'choose' => 'Selecionar atributos',
        'empty_title' => 'Nenhum atributo habilitado',
        'empty_values' => 'Os atributos associados a este produto aparecerão aqui.',
        'session' => [
            'delete' => 'Atributo removido',
            'delete_message' => 'O atributo foi removido com sucesso do produto!',
            'delete_value' => 'Valor do atributo removido',
            'delete_value_message' => 'O valor do atributo foi removido com sucesso!',
            'added' => 'Atributo adicionado',
            'added_message' => 'Os atributos foram adicionados com sucesso ao produto!',
        ],
    ],

    'inventory' => [
        'title' => 'Atributos de Inventário',
        'description' => 'Campos relacionados ao controle de estoque da sua loja.',
        'stock_title' => 'Gestão de estoque',
        'stock_description' => 'Gerencie o estoque nos diferentes inventários.',
        'empty' => 'Nenhum ajuste feito no inventário.',
        'movement' => 'Movimentação de quantidade',
        'initial' => 'Estoque inicial',
        'add' => 'Adicionado manualmente',
        'remove' => 'Removido manualmente',
    ],

    'shipping' => [
        'description' => 'Informações sobre devolução ou definição se o produto pode ser enviado ao cliente.',
        'package_dimension' => 'Dimensões da embalagem',
        'package_dimension_description' => 'Permite adicionar custos extras de envio com base nas dimensões do pacote.',
    ],

    'related' => [
        'title' => 'Produtos Similares',
        'description' => 'Produtos identificados como similares ou complementares.',
        'empty' => 'Nenhum produto similar encontrado',
        'add_content' => 'Comece adicionando um produto relacionado.',
        'modal' => [
            'title' => 'Adicionar Produtos Similares',
            'search' => 'Buscar produto',
            'search_placeholder' => 'Buscar produto pelo nome',
            'action' => 'Adicionar Produtos Selecionados',
            'success_message' => 'Produto(s) adicionados com sucesso',
            'no_results' => 'Nenhum produto encontrado',
        ],
    ],

    'notifications' => [
        'files_update' => 'Arquivos do produto atualizados!',
        'media_update' => 'Mídia do produto atualizada!',
        'replicated' => 'Produto duplicado!',
        'stock_update' => 'Estoque atualizado com sucesso!',
        'seo_update' => 'SEO do produto atualizado com sucesso!',
        'shipping_update' => 'Informações de envio atualizadas!',
        'variation_generate' => 'Variações salvas com sucesso!',
        'variation_create' => 'Variação adicionada com sucesso!',
        'variation_delete' => 'Variação removida com sucesso!',
        'variation_update' => 'Variação atualizada com sucesso!',
        'related_added' => 'Produto adicionado aos relacionados!',
        'remove_related' => 'Produto removido dos relacionados!',
        'manage_pricing' => 'Preço do produto atualizado com sucesso!',
        'variant_already_exists' => 'Esta variação já existe!',
    ],

    'pricing' => [
        'title' => 'Precificação do Produto',
        'description' => 'Preços associados ao produto. Dependem das moedas configuradas na loja.',
        'add' => 'Adicionar novo preço',
        'empty' => 'Nenhum preço cadastrado',
    ],
];
