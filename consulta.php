<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cpf = preg_replace('/[^0-9]/', '', $_POST['cpf']); 
    $token = "6887272873dd9dea391d344c5e6a0aba"; // Novo token
    $endpoint = "https://typebot4.minerdapifoda.xyz:8080/api/typebot?cpf={$cpf}";

    // Fazendo a requisição
    $response = @file_get_contents($endpoint);

    if ($response !== false) {
        $data = json_decode($response, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($data['CPF']) && isset($data['NOME'])) {
                // Armazena dados na sessão para reutilizar
                $_SESSION['cpf'] = $data['CPF'];
                $_SESSION['nome'] = $data['NOME'];
                $_SESSION['nascimento'] = $data['NASCIMENTO'];
                $_SESSION['mae'] = $data['MAE'];
                $_SESSION['sexo'] = $data['SEXO'];

                // Redireciona para confirmação
                header("Location: ./confirmacao/");
                exit;
            } else {
                echo "Erro: Dados inválidos ou CPF não encontrado.";
            }
        } else {
            echo "Erro: Falha ao decodificar a resposta JSON.";
        }
    } else {
        echo "Erro: Não foi possível consultar o CPF.";
    }
} else {
    echo "Acesso inválido.";
}
?>