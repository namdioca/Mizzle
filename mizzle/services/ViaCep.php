<?php

class ViaCep
{
    public static function normalizar(string $cep): string
    {
        return preg_replace('/\D/', '', $cep);
    }

    public static function consultar(string $cep): array
    {
        $cep = self::normalizar($cep);
        if (strlen($cep) !== 8) {
            return ['ok' => false, 'erro' => 'O CEP deve ter 8 dígitos.'];
        }

        $url = rtrim(VIACEP_URL, '/') . '/' . $cep . '/json/';
        $corpo = self::requisitar($url);
        if ($corpo === null) {
            return ['ok' => false, 'erro' => 'Não foi possível consultar o CEP agora. Preencha o endereço manualmente.', 'indisponivel' => true];
        }

        $dados = json_decode($corpo, true);
        if (!is_array($dados)) {
            return ['ok' => false, 'erro' => 'Resposta inesperada do serviço de CEP.', 'indisponivel' => true];
        }
        if (!empty($dados['erro'])) {
            return ['ok' => false, 'erro' => 'CEP não encontrado. Preencha o endereço manualmente.'];
        }

        return [
            'ok'     => true,
            'cep'    => $cep,
            'rua'    => $dados['logradouro'] ?? '',
            'bairro' => $dados['bairro'] ?? '',
            'cidade' => $dados['localidade'] ?? '',
            'estado' => $dados['uf'] ?? '',
        ];
    }

    private static function requisitar(string $url): ?string
    {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 5,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            ]);
            $resposta = curl_exec($ch);
            $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            return ($resposta !== false && $http === 200) ? $resposta : null;
        }

        $ctx = stream_context_create(['http' => ['timeout' => 5, 'ignore_errors' => false, 'header' => "Accept: application/json\r\n"]]);
        $resposta = @file_get_contents($url, false, $ctx);
        return $resposta === false ? null : $resposta;
    }
}
