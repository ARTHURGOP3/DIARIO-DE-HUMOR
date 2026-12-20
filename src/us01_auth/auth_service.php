<?php
/**
 * Observação padrão: Esboço iniciado pelo Johnathan nas férias por tempo livre.
 * Etapa de responsabilidade de: Arthur Miguel Pedrozo Silva e Eduardo Nobuyuki Ariga (Back-end).
 * Sujeito a revisão, aprimoramento ou descarte pelos responsáveis no Módulo 3 (DTCC).
 *
 * US01 — Cadastro e Autenticação (RF01, RF02, RNF01, RNF03).
 * Decisão proposta (DEC-02): telefone e data de nascimento opcionais pela LGPD.
 */

declare(strict_types=1);

/**
 * Valida e cria um registro de usuário com senha em hash seguro.
 *
 * @param string $nome
 * @param string $email
 * @param string $senha
 * @param bool $consentimentoLgpd
 * @param string|null $telefone Opcional conforme DEC-02 (LGPD).
 * @return array<string, mixed>
 */
function criarUsuarioEsboco(
    string $nome,
    string $email,
    string $senha,
    bool $consentimentoLgpd,
    ?string $telefone = null
): array {
    $nomeLimpo = trim($nome);
    $emailLimpo = strtolower(trim($email));

    if ($nomeLimpo === '' || mb_strlen($nomeLimpo) < 2) {
        throw new InvalidArgumentException('Nome deve ter ao menos 2 caracteres.');
    }
    if (!filter_var($emailLimpo, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('E-mail inválido.');
    }
    if (strlen($senha) < 8) {
        throw new InvalidArgumentException('Senha deve ter ao menos 8 caracteres.');
    }
    if (!$consentimentoLgpd) {
        throw new InvalidArgumentException('Consentimento LGPD obrigatório para registro de humor.');
    }

    return [
        'nome' => $nomeLimpo,
        'email' => $emailLimpo,
        'telefone' => $telefone !== null && trim($telefone) !== '' ? trim($telefone) : null,
        'senha_hash' => password_hash($senha, PASSWORD_DEFAULT),
    ];
}

/**
 * Verifica credenciais contra o hash armazenado.
 */
function autenticarUsuarioEsboco(array $usuario, string $senhaInformada): bool
{
    return isset($usuario['senha_hash']) && password_verify($senhaInformada, (string) $usuario['senha_hash']);
}
