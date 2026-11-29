<?php
/** Endereço da conta (tabela enderecos; um endereço por usuário). */
class Endereco extends Model
{
    public function buscarPorUsuario(int $idUsuario): array
    {
        return $this->linha('SELECT rua, numero, complemento, bairro, cidade, estado, cep FROM enderecos WHERE id_usuarios = ?', [$idUsuario]) ?? [];
    }

    public function salvar(int $idUsuario, array $d): void
    {
        $this->consultar(
            'INSERT INTO enderecos (id_usuarios, rua, numero, complemento, bairro, cidade, estado, cep)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE rua = VALUES(rua), numero = VALUES(numero), complemento = VALUES(complemento),
                 bairro = VALUES(bairro), cidade = VALUES(cidade), estado = VALUES(estado), cep = VALUES(cep)',
            [$idUsuario, $d['rua'], (int) $d['numero'], $d['complemento'] !== '' ? $d['complemento'] : null,
             $d['bairro'] !== '' ? $d['bairro'] : null, $d['cidade'], $d['estado'], $d['cep']]
        );
    }

    /**
     * Lê os campos de endereço do POST (end_*) e valida.
     * Se o CEP é válido mas rua/cidade/estado vieram vazios (ex.: sem JavaScript), completa pela API de CEP.
     * Retorna [dados, erro] - "dados" sempre traz o que foi digitado, para repreencher o formulário.
     */
    public static function lerPost(): array
    {
        $d = [
            'rua'         => trim($_POST['end_rua'] ?? ''),
            'numero'      => trim($_POST['end_numero'] ?? ''),
            'complemento' => trim($_POST['end_complemento'] ?? ''),
            'bairro'      => trim($_POST['end_bairro'] ?? ''),
            'cidade'      => trim($_POST['end_cidade'] ?? ''),
            'estado'      => strtoupper(trim($_POST['end_estado'] ?? '')),
            'cep'         => ViaCep::normalizar($_POST['end_cep'] ?? ''),
        ];

        if (strlen($d['cep']) === 8 && ($d['rua'] === '' || $d['cidade'] === '' || $d['estado'] === '')) {
            $r = ViaCep::consultar($d['cep']);
            if ($r['ok']) {
                $d['rua']    = $d['rua'] !== '' ? $d['rua'] : $r['rua'];
                $d['bairro'] = $d['bairro'] !== '' ? $d['bairro'] : $r['bairro'];
                $d['cidade'] = $d['cidade'] !== '' ? $d['cidade'] : $r['cidade'];
                $d['estado'] = $d['estado'] !== '' ? $d['estado'] : $r['estado'];
            }
        }

        if ($d['rua'] === '' || $d['numero'] === '' || $d['cidade'] === '' || $d['estado'] === '' || $d['cep'] === '') {
            return [$d, 'Preencha o endereço: CEP, rua, número, cidade e estado.'];
        }
        if (!ctype_digit($d['numero']) || (int) $d['numero'] <= 0 || (int) $d['numero'] > 2147483647) {
            return [$d, 'O número do endereço deve ser um número inteiro maior que zero.'];
        }
        if (mb_strlen($d['rua']) > 100)         return [$d, 'A rua pode ter no máximo 100 caracteres.'];
        if (mb_strlen($d['cidade']) > 50)       return [$d, 'A cidade pode ter no máximo 50 caracteres.'];
        if (mb_strlen($d['complemento']) > 55)  return [$d, 'O complemento pode ter no máximo 55 caracteres.'];
        if (mb_strlen($d['bairro']) > 80)       return [$d, 'O bairro pode ter no máximo 80 caracteres.'];
        if (!in_array($d['estado'], UFS_BRASIL, true)) return [$d, 'Informe um estado válido (sigla de 2 letras, ex.: SP).'];
        if (strlen($d['cep']) !== 8)            return [$d, 'O CEP deve ter 8 dígitos.'];
        return [$d, null];
    }
}
