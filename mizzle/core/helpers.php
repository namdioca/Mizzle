<?php
/** Funções auxiliares usadas por controllers e views. */

function esc($valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

/** URL interna no formato do roteador: index.php?page=NOME&chave=valor */
function url(string $pagina, array $params = []): string
{
    return 'index.php?' . http_build_query(['page' => $pagina] + $params);
}

function redirecionar(string $pagina, array $params = []): void
{
    header('Location: ' . url($pagina, $params));
    exit;
}

function precoLabel($valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function faixaLabel(?string $faixa): string
{
    return FAIXAS[$faixa]['rotulo'] ?? (string) $faixa;
}

function categoriaLabel(?string $slug): string
{
    return CATEGORIAS[$slug]['nome'] ?? ucfirst(str_replace('-', ' ', (string) $slug));
}

function tituloSecao(string $slug, string $nome): string
{
    return CATEGORIAS[$slug]['secao'] ?? ('Jogos de ' . mb_strtolower($nome));
}

function formatarData(?string $data): string
{
    return $data ? date('d/m/Y', strtotime($data)) : '';
}

/** Caminho relativo da capa enviada ou null. Só aceita arquivos dentro de public/uploads. */
function capaUrl(?string $imagem): ?string
{
    return ($imagem && str_starts_with($imagem, 'public/uploads/')) ? $imagem : null;
}

/** Conteúdo da capa: imagem enviada pelo admin ou o emoji do games.json. */
function capaHtml(array $jogo): string
{
    if ($img = capaUrl($jogo['imagem'] ?? null)) {
        return '<img src="' . esc($img) . '" alt="Capa de ' . esc($jogo['titulo']) . '">';
    }
    return esc($jogo['emoji'] ?: '🎮');
}

/** Confete decorativo (antes gerado por JS) - agora renderizado no servidor. */
function confete(int $quantidade = 12): string
{
    $cores = ['#ff9393', '#c7b8fe', '#b3fbad', '#93b5ff', '#feb8e9', '#b8e3fe', '#ffa3e8', '#a5fdeb', '#b6f6b6', '#f6b599'];
    $html = '<div class="confetti-layer" aria-hidden="true">';
    for ($i = 0; $i < $quantidade; $i++) {
        $tam = random_int(20, 48);
        $html .= sprintf(
            '<span style="width:%dpx;height:%dpx;left:%d%%;top:%d%%;background:%s;border-radius:%s;transform:rotate(%ddeg)"></span>',
            $tam, $tam, random_int(0, 100), random_int(0, 100), $cores[$i % count($cores)],
            $i % 3 === 0 ? '50%' : '4px', random_int(0, 360)
        );
    }
    return $html . '</div>';
}

/* ---------------- Sessão, flash e autenticação ---------------- */

function estaLogado(): bool
{
    return isset($_SESSION['usuario']['id_usuarios']);
}

function usuarioLogado(): ?array
{
    return $_SESSION['usuario'] ?? null;
}

function ehAdmin(): bool
{
    return estaLogado() && !empty($_SESSION['usuario']['is_admin']);
}

/** Grava (com $msg) ou lê e apaga (sem $msg) uma mensagem de uma só exibição. */
function flash(string $tipo, ?string $msg = null): ?string
{
    if ($msg !== null) {
        $_SESSION['flash'][$tipo] = $msg;
        return null;
    }
    $valor = $_SESSION['flash'][$tipo] ?? null;
    unset($_SESSION['flash'][$tipo]);
    return $valor;
}

/* ---------------- CSRF ---------------- */

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="_csrf" value="' . esc(csrfToken()) . '">';
}

/** Impede redirecionamento para fora do site: só aceita "index.php?page=...". */
function urlInternaSegura(?string $url): ?string
{
    return ($url && preg_match('/^index\.php\?page=[a-z_]+(&[\w%=\-\.\[\]+]*)*$/i', $url)) ? $url : null;
}

/** Salva uma imagem enviada por formulário. Valida o tipo real do arquivo e o tamanho. */
function salvarImagemUpload(string $campo, string $pastaRelativa, string $prefixo, int $maxMB = 5): ?string
{
    if (empty($_FILES[$campo]['tmp_name']) || ($_FILES[$campo]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES[$campo]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Não foi possível enviar a imagem. Tente outro arquivo.');
    }
    if ($_FILES[$campo]['size'] > $maxMB * 1024 * 1024) {
        throw new RuntimeException("A imagem deve ter no máximo {$maxMB} MB.");
    }
    $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES[$campo]['tmp_name']);
    if (!isset($permitidos[$tipo])) {
        throw new RuntimeException('Formato de imagem inválido. Use JPG, PNG, GIF ou WEBP.');
    }
    $pasta = BASE_PATH . '/' . $pastaRelativa;
    if (!is_dir($pasta)) {
        mkdir($pasta, 0755, true);
    }
    $nome = $prefixo . time() . '_' . bin2hex(random_bytes(4)) . '.' . $permitidos[$tipo];
    if (!move_uploaded_file($_FILES[$campo]['tmp_name'], $pasta . $nome)) {
        throw new RuntimeException('Não foi possível salvar a imagem no servidor.');
    }
    return $pastaRelativa . $nome;
}

/** URL da página atual no formato interno (para voltar depois de uma ação). */
function urlAtual(): string
{
    $q = $_SERVER['QUERY_STRING'] ?? '';
    return urlInternaSegura('index.php?' . $q) ?? url('home');
}
