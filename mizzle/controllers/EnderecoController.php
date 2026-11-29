<?php
/** API de endereço (JSON): GET index.php?page=api_cep&cep=01310100 */
class EnderecoController extends Controller
{
    public function cep(): void
    {
        // Limite simples por sessão para não sobrecarregar o serviço externo: 20 consultas por minuto.
        $agora = time();
        $_SESSION['cep_hits'] = array_values(array_filter($_SESSION['cep_hits'] ?? [], fn ($t) => $t > $agora - 60));
        if (count($_SESSION['cep_hits']) >= 20) {
            $this->json(['ok' => false, 'erro' => 'Muitas consultas. Aguarde um instante.'], 429);
        }
        $_SESSION['cep_hits'][] = $agora;

        $r = ViaCep::consultar((string) ($_GET['cep'] ?? ''));
        $status = $r['ok'] ? 200 : (!empty($r['indisponivel']) ? 502 : 404);
        $this->json($r, $status);
    }
}
