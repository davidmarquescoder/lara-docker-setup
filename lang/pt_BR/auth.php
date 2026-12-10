<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'Essas credenciais não foram encontradas em nossos registros.',
    'password' => 'A senha informada está incorreta.',
    'throttle' => 'Muitas tentativas de login. Tente novamente em :seconds segundos.',
    'login' => 'Seja bem-vindo, :name! 🎉',
    'logout' => 'Você saiu da sua conta!',
    'show' => 'Informações do usuário retornadas!',
    'verify' => 'Verificação de email enviada!',
    'verified' => 'Email verificado com sucesso!',
    'inactive' => 'Sua conta está desativada. Entre em contato com o suporte.',

    'password_change' => [
        'required' => 'Você precisa alterar sua senha antes de continuar.',
        'success' => 'Senha alterada com sucesso.',
    ],

    'social' => [
        'failed' => 'A autorização expirou ou já foi usada. Comece o login novamente.',
        'unavailable' => 'Não foi possível concluir o login social agora. Tente novamente em instantes.',
    ],

    'two_factor' => [
        'setup' => 'Escaneie o QR code no app autenticador e informe o código gerado.',
        'enabled' => 'Autenticação de dois fatores ativada.',
        'disabled' => 'Autenticação de dois fatores desativada.',
        'recovery_codes' => 'Novos códigos de recuperação gerados.',
        'invalid' => 'Código inválido. Confira o app autenticador e tente novamente.',
        'expired' => 'A verificação expirou. Entre com e-mail e senha novamente.',
        'already_enabled' => 'A autenticação de dois fatores já está ativa.',
        'not_started' => 'Comece a ativação novamente.',
        'not_enabled' => 'A autenticação de dois fatores não está ativa.',
        'social' => 'Contas Google usam a verificação em duas etapas da própria conta Google.',
    ],

    'sessions' => [
        'listed' => 'Sessões ativas.',
        'revoked' => 'Sessão encerrada.',
        'not_found' => 'Esta sessão já foi encerrada.',
        'current' => 'Para encerrar a sessão atual, use Desconectar.',
    ],

    'delete_account' => [
        'success' => 'Sua conta foi excluída.',
        'confirmation' => 'Digite :phrase para confirmar.',
        'owner_with_members' => 'Você é proprietário de :company, que tem outros membros. Remova os membros antes de excluir a conta.',
    ],

];
