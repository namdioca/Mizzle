<?php
/**
 * Instalador do Mizzle.
 *   Terminal:  php database/instalar.php
 *   Navegador: http://localhost/mizzle/database/instalar.php  (só funciona enquanto o banco estiver vazio)
 *
 * 1) cria o banco (se não existir)  2) cria as tabelas (mizzle.sql)
 * 3) importa data/games.json         4) cria o administrador inicial
 * Pode ser executado de novo sem duplicar nada.
 */
require_once __DIR__ . '/../config/config.php';

$cli = PHP_SAPI === 'cli';
function saida(string $m): void { echo $m . (PHP_SAPI === 'cli' ? "\n" : "<br>\n"); }

if (!$cli) {
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><meta charset="utf-8"><title>Instalador Mizzle</title><body style="font-family:sans-serif;max-width:640px;margin:40px auto">';
    echo '<h1>Instalador Mizzle</h1>';
}

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    if (!$cli) {
        $existe = $pdo->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = " . $pdo->quote(DB_NAME) . " AND table_name = 'jogos'")->fetchColumn();
        if ($existe && $pdo->query('SELECT COUNT(*) FROM `' . DB_NAME . '`.jogos')->fetchColumn() > 0) {
            http_response_code(403);
            exit('<p>O Mizzle já está instalado. Para reinstalar, use o terminal: <code>php database/instalar.php</code>.</p>');
        }
    }

    $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE `' . DB_NAME . '`');
    saida('✔ Banco "' . DB_NAME . '" pronto.');

    // Tabelas: executa cada instrução do mizzle.sql (removendo comentários "--")
    $sql = preg_replace('/^\s*--.*$/m', '', file_get_contents(__DIR__ . '/mizzle.sql'));
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $instrucao) {
        $pdo->exec($instrucao);
    }
    saida('✔ Tabelas criadas.');

    // Jogos: importa data/games.json
    $jogos = json_decode((string) file_get_contents(DATA_JSON), true);
    if (!is_array($jogos)) {
        throw new RuntimeException('data/games.json inválido.');
    }

    $stCat = $pdo->prepare('INSERT INTO categorias (slug, nome) VALUES (?, ?) ON DUPLICATE KEY UPDATE nome = VALUES(nome)');
    foreach (CATEGORIAS as $slug => $info) {
        $stCat->execute([$slug, $info['nome']]);
    }

    $buscaCat = $pdo->prepare('SELECT id_categorias FROM categorias WHERE slug = ?');
    $novaCat  = $pdo->prepare('INSERT INTO categorias (slug, nome) VALUES (?, ?)');
    $novaDev  = $pdo->prepare('INSERT INTO desenvolvedoras (nome) VALUES (?) ON DUPLICATE KEY UPDATE id_desenvolvedoras = LAST_INSERT_ID(id_desenvolvedoras)');
    $upJogo   = $pdo->prepare(
        'INSERT INTO jogos (codigo, id_desenvolvedoras, titulo, descricao, preco, classificacao_etaria, imagem, cor, emoji, destaque)
         VALUES (:codigo, :dev, :titulo, :descricao, :preco, :faixa, :imagem, :cor, :emoji, :destaque)
         ON DUPLICATE KEY UPDATE id_desenvolvedoras = VALUES(id_desenvolvedoras), titulo = VALUES(titulo), descricao = VALUES(descricao),
             preco = VALUES(preco), classificacao_etaria = VALUES(classificacao_etaria), cor = VALUES(cor), emoji = VALUES(emoji), destaque = VALUES(destaque)'
    );
    $idJogo  = $pdo->prepare('SELECT id_jogos FROM jogos WHERE codigo = ?');
    $liga    = $pdo->prepare('INSERT IGNORE INTO jogos_categorias (id_jogos, id_categorias) VALUES (?, ?)');

    $n = 0;
    foreach ($jogos as $j) {
        $buscaCat->execute([$j['categoria']]);
        $idCat = $buscaCat->fetchColumn();
        if (!$idCat) {
            $novaCat->execute([$j['categoria'], ucfirst($j['categoria'])]);
            $idCat = $pdo->lastInsertId();
        }
        $novaDev->execute([$j['desenvolvedor']]);
        $idDev = (int) $pdo->lastInsertId();

        $upJogo->execute([
            ':codigo' => $j['id'], ':dev' => $idDev, ':titulo' => $j['nome'], ':descricao' => $j['descricao'],
            ':preco' => $j['preco'], ':faixa' => $j['faixa'], ':imagem' => $j['imagem'] ?? null,
            ':cor' => $j['cor'] ?? '#eeeeee', ':emoji' => $j['emoji'] ?? '🎮', ':destaque' => !empty($j['destaque']) ? 1 : 0,
        ]);
        $idJogo->execute([$j['id']]);
        $liga->execute([$idJogo->fetchColumn(), $idCat]);
        $n++;
    }
    saida("✔ $n jogos importados de data/games.json.");

    // Administrador inicial
    $adm = $pdo->prepare('SELECT id_usuarios FROM usuarios WHERE email = ?');
    $adm->execute([ADMIN_EMAIL]);
    if (!$adm->fetchColumn()) {
        $pdo->prepare('INSERT INTO usuarios (nome_usuario, email, senha, data_nascimento, is_admin) VALUES (?, ?, ?, ?, 1)')
            ->execute([ADMIN_USUARIO, ADMIN_EMAIL, password_hash(ADMIN_SENHA_INICIAL, PASSWORD_DEFAULT), '1990-01-01']);
        saida('✔ Administrador criado: ' . ADMIN_EMAIL . ' / ' . ADMIN_SENHA_INICIAL . ' (troque a senha!)');
    } else {
        saida('✔ Administrador já existia.');
    }

    saida($cli ? 'Pronto! Abra o site em index.php' : '<p><a href="../index.php">Abrir o site →</a></p>');
} catch (Throwable $e) {
    http_response_code(500);
    saida('✘ Erro: ' . htmlspecialchars($e->getMessage()));
    exit(1);
}
