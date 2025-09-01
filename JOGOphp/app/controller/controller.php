<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');


if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}


require_once '../model/model.php';

function processarTentativa() {
    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        return [
            'sucesso' => false,
            'mensagem' => 'Método não permitido'
        ];
    }
    

    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['nome']) || empty(trim($input['nome']))) {
        return [
            'sucesso' => false,
            'mensagem' => 'Nome do jogador é obrigatório'
        ];
    }
    
    $nomeDigitado = trim($input['nome']);
    

    $resultado = buscarJogador($nomeDigitado);
    
    if ($resultado['encontrado']) {
        return [
            'sucesso' => true,
            'acertou' => true,
            'posicao' => $resultado['posicao'],
            'nome' => $resultado['nome'],
            'foto' => $resultado['foto'],
            'mensagem' => "✅ Acertou {$resultado['nome']}!"
        ];
    } else {
        return [
            'sucesso' => true,
            'acertou' => false,
            'mensagem' => '❌ Errou, tente novamente!'
        ];
    }
}


function obterEstadoInicial() {
    return [
        'sucesso' => true,
        'jogadores' => obterTodosJogadores(),
        'totalJogadores' => 11
    ];
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $acao = isset($_GET['acao']) ? $_GET['acao'] : 'tentativa';
    
    switch ($acao) {
        case 'tentativa':
            $resposta = processarTentativa();
            break;
        case 'iniciar':
            $resposta = obterEstadoInicial();
            break;
        default:
            $resposta = [
                'sucesso' => false,
                'mensagem' => 'Ação não reconhecida'
            ];
    }
} else if ($_SERVER['REQUEST_METHOD'] == 'GET') {
 
    $resposta = obterEstadoInicial();
} else {
    $resposta = [
        'sucesso' => false,
        'mensagem' => 'Método não suportado'
    ];
}

echo json_encode($resposta, JSON_UNESCAPED_UNICODE);
?>





