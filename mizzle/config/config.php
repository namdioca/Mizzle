<?php
// Carrega as credenciais locais (se existirem) antes dos padrões
$dbLocal = __DIR__ . '/db.local.php';
if (is_file($dbLocal)) {
    require $dbLocal;
}

defined('DB_HOST') || define('DB_HOST', getenv('MIZZLE_DB_HOST') ?: 'localhost');
defined('DB_PORT') || define('DB_PORT', getenv('MIZZLE_DB_PORT') ?: '3306');
defined('DB_NAME') || define('DB_NAME', getenv('MIZZLE_DB_NAME') ?: 'mizzle');
defined('DB_USER') || define('DB_USER', getenv('MIZZLE_DB_USER') ?: 'root');
defined('DB_PASS') || define('DB_PASS', getenv('MIZZLE_DB_PASS') !== false ? getenv('MIZZLE_DB_PASS') : '');

/** API de endereço (ViaCEP - resposta em JSON). */
define('VIACEP_URL', getenv('MIZZLE_VIACEP_URL') ?: 'https://viacep.com.br/ws');

/** Administrador criado pelo instalador (troque a senha depois do primeiro acesso!). */
define('ADMIN_EMAIL', 'admin@mizzle.com');
define('ADMIN_USUARIO', 'admin');
define('ADMIN_SENHA_INICIAL', 'mizzle123');

define('BASE_PATH', dirname(__DIR__));
define('DATA_JSON', BASE_PATH . '/data/games.json');

const FAIXAS = [
    '0-5'  => ['menu' => 'Jogos 0–5',  'rotulo' => '0 a 5 anos'],
    '6-8'  => ['menu' => 'Jogos 6–8',  'rotulo' => '6 a 8 anos'],
    '9-12' => ['menu' => 'Jogos 9–12', 'rotulo' => '9 a 12 anos'],
];

const CATEGORIAS = [
    'maquiagem'     => ['nome' => 'Maquiagem',     'secao' => 'Jogos de maquiar'],
    'acao'          => ['nome' => 'Ação',          'secao' => 'Jogos de ação'],
    'cozinha'       => ['nome' => 'Cozinha',       'secao' => 'Jogos de cozinha'],
    'aventura'      => ['nome' => 'Aventura',      'secao' => 'Jogos de aventura'],
    'educativo'     => ['nome' => 'Educativo',     'secao' => 'Jogos educativos'],
    'quebra-cabeca' => ['nome' => 'Quebra-cabeça', 'secao' => 'Jogos de quebra-cabeça'],
];

const PALETA_CAPAS = ['#ffa3e8', '#feb8e9', '#c7b8fe', '#93b5ff', '#a5fdeb', '#ff9393', '#b3fbad', '#f6b599', '#b8e3fe', '#b6f6b6'];

const UFS_BRASIL = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
