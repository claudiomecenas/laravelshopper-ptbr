<?php

declare(strict_types=1);

// return [

//     'login' => [
//         'title' => 'Welcome Back !',
//         'or' => 'Or',
//         'return_landing' => 'Return to the landing page',
//         'forgot_password' => 'Forgot your password?',
//         'action' => 'Login',
//         'failed' => 'These credentials do not match our records.',
//         'throttled' => 'Too many login attempts. Please try again in :seconds seconds.',
//         'return_login' => 'Back to login',
//     ],

//     'reset' => [
//         'title' => 'Reset password',
//         'message' => 'Enter your email and the new password you\'d like to use to access your account.',
//         'action' => 'Update password',
//     ],

//     'email' => [
//         'title' => 'Reset your password',
//         'message' => 'Enter the email address you used when creating your account and we will send you instructions to reset your password.',
//         'action' => 'Send password reset mail',
//         'return_to_login' => 'Return to login page',
//         'mail' => [
//             'content' => 'You are receiving this email because we received a password reset request for your account.',
//             'action' => 'Reset password',
//             'message' => 'If you did not request a password reset, no further action is required.',
//         ],
//     ],

//     'two_factor' => [
//         'title' => 'Login with Two-Factor',
//         'subtitle' => 'Authenticate Your Account',
//         'authentication_code' => 'Please confirm access to your account by entering the authentication code provided by your authenticator application.',
//         'recovery_code' => 'Please confirm access to your account by entering one of your emergency recovery codes.',
//         'remember' => 'Can\'t remember this code?',
//         'use_recovery_code' => 'Use a recovery code',
//         'use_authentication_code' => 'Use an authentication code',
//         'action' => 'Login',
//     ],

//     'account' => [
//         'meta_title' => 'Profile Account',
//         'title' => 'My profile',

//         'device_title' => 'Devices',
//         'device_description' => 'You\'re currently logged in on these devices. If you don\'t recognize a device, log out to keep your account secure.',
//         'empty_device' => 'If necessary, you may logout of all of your other browser sessions across all of your devices.',
//         'current_device' => 'This device',
//         'device_last_activity' => 'Last active',
//         'device_location' => 'Unable to recover this location.',
//         'device_enabled_feature' => 'Database session driver are needed to enable this feature.',

//         'password_title' => 'Update Password',
//         'password_description' => 'Ensure your account is using a long, random password to stay secure.',
//         'password_helper_validation' => 'Your password must be more than 8 characters long and must contain at least 1 uppercase, 1 lowercase and 1 digit.',

//         'two_factor_title' => 'Two Factor Authentication',
//         'two_factor_description' => 'After entering your password, verify your identity with a second authentication method.',
//         'two_factor_enabled' => 'You have enabled two factor authentication.',
//         'two_factor_disabled' => 'You have not enabled two factor authentication.',
//         'two_factor_install_message' => 'To use two factor authentication, you must install the Google Authenticator application on your smartphone.',
//         'two_factor_secure' => 'With two factor authentication, only you can access your account — even if someone else has your password.',
//         'two_factor_activation_message' => 'When two factor authentication is enabled, you will be prompted for a secure, random token during authentication. You may retrieve this token from your phone\'s Google Authenticator application.',
//         'two_factor_is_enabled' => 'Two factor authentication is now enabled. Scan the following QR code using your phone\'s authenticator application.',
//         'two_factor_store_recovery_codes' => 'Store these recovery codes in a secure password manager. They can be used to recover access to your account if your two factor authentication device is lost.',

//         'profile_title' => 'Profile Information',
//         'profile_description' => 'Update your account\'s profile information and email address.',
//     ],

// ];

return [

    'login' => [
        'title' => 'Bem-vindo de volta!',
        'or' => 'Ou',
        'return_landing' => 'Voltar para a página inicial',
        'forgot_password' => 'Esqueceu sua senha?',
        'action' => 'Entrar',
        'failed' => 'Essas credenciais não correspondem aos nossos registros.',
        'throttled' => 'Muitas tentativas de login. Tente novamente em :seconds segundos.',
        'return_login' => 'Voltar para login',
    ],

    'reset' => [
        'title' => 'Redefinir senha',
        'message' => 'Informe seu e-mail e a nova senha que deseja usar para acessar sua conta.',
        'action' => 'Atualizar senha',
    ],

    'email' => [
        'title' => 'Redefinir sua senha',
        'message' => 'Informe o e-mail usado ao criar sua conta e enviaremos instruções para redefinir sua senha.',
        'action' => 'Enviar e-mail de redefinição',
        'return_to_login' => 'Voltar para login',
        'mail' => [
            'content' => 'Você está recebendo este e-mail porque recebemos uma solicitação de redefinição de senha.',
            'action' => 'Redefinir senha',
            'message' => 'Se você não solicitou a redefinição, nenhuma ação adicional é necessária.',
        ],
    ],

    'two_factor' => [
        'title' => 'Login com Dois Fatores',
        'subtitle' => 'Autentique sua conta',
        'authentication_code' => 'Confirme o acesso informando o código gerado pelo seu aplicativo autenticador.',
        'recovery_code' => 'Confirme o acesso informando um dos seus códigos de recuperação.',
        'remember' => 'Não lembra este código?',
        'use_recovery_code' => 'Usar código de recuperação',
        'use_authentication_code' => 'Usar código de autenticação',
        'action' => 'Entrar',
    ],

    'account' => [
        'meta_title' => 'Conta do Perfil',
        'title' => 'Meu perfil',

        'device_title' => 'Dispositivos',
        'device_description' => 'Você está logado nestes dispositivos. Se não reconhecer algum, encerre a sessão para manter sua conta segura.',
        'empty_device' => 'Se necessário, você pode sair de todas as outras sessões do navegador.',
        'current_device' => 'Este dispositivo',
        'device_last_activity' => 'Última atividade',
        'device_location' => 'Não foi possível identificar a localização.',
        'device_enabled_feature' => 'O driver de sessão via banco de dados é necessário para habilitar este recurso.',

        'password_title' => 'Atualizar senha',
        'password_description' => 'Use uma senha longa e aleatória para manter sua conta segura.',
        'password_helper_validation' => 'Sua senha deve ter mais de 8 caracteres e conter ao menos 1 letra maiúscula, 1 minúscula e 1 número.',

        'two_factor_title' => 'Autenticação em Dois Fatores',
        'two_factor_description' => 'Após inserir sua senha, confirme sua identidade com um segundo método.',
        'two_factor_enabled' => 'Você ativou a autenticação em dois fatores.',
        'two_factor_disabled' => 'Você ainda não ativou a autenticação em dois fatores.',
        'two_factor_install_message' => 'Para usar este recurso, instale o aplicativo Google Authenticator no seu celular.',
        'two_factor_secure' => 'Com dois fatores, apenas você pode acessar sua conta — mesmo que alguém tenha sua senha.',
        'two_factor_activation_message' => 'Ao ativar, será solicitado um token seguro gerado pelo aplicativo autenticador.',
        'two_factor_is_enabled' => 'Autenticação em dois fatores ativada. Escaneie o QR Code com seu aplicativo autenticador.',
        'two_factor_store_recovery_codes' => 'Guarde estes códigos em local seguro. Eles permitem recuperar acesso caso perca seu dispositivo.',

        'profile_title' => 'Informações do perfil',
        'profile_description' => 'Atualize as informações do seu perfil e e-mail.',
    ],

];

