<?php

$jogadores = [
    "goleiro" => [
        "nome" => "Keylor Navas",
        "foto" => "https://i.pinimg.com/736x/c9/50/d1/c950d1b229ece12699d761d28e29b876.jpg"
    ],
    "ld" => [
        "nome" => "Dani Carvajal", 
        "foto" => "https://i.pinimg.com/1200x/c1/44/dc/c144dcde46e2fc8deb609e6c0fe6c548.jpg"
    ],
    "z1" => [
        "nome" => "Sergio Ramos",
        "foto" => "https://i.pinimg.com/1200x/df/fa/c2/dffac2b6b4c4f305ab0ef89280a61ce1.jpg"
    ],
    "z2" => [
        "nome" => "Raphael Varane",
        "foto" => "https://i.pinimg.com/1200x/f3/87/8d/f3878d43d0d8546e3658397e53c7b993.jpg"
    ],
    "le" => [
        "nome" => "Marcelo",
        "foto" => "https://i.pinimg.com/736x/ec/e2/79/ece279947173b144dead260e2e59a26f.jpg"
    ],
    "vol" => [
        "nome" => "Casemiro",
        "foto" => "https://i.pinimg.com/1200x/b6/b9/ef/b6b9efbd8216e73ecf763695c512efee.jpg"
    ],
    "mc1" => [
        "nome" => "Luca Modric",
        "foto" => "https://i.pinimg.com/1200x/5b/67/36/5b6736d44744d95e34b22daebcda048a.jpg"
    ],
    "mc2" => [
        "nome" => "Toni Kroos",
        "foto" => "https://i.pinimg.com/736x/3c/7d/37/3c7d37f9a5ad8d0791440416851b1954.jpg"
    ],
    "meia" => [
        "nome" => "Isco",
        "foto" => "https://i.pinimg.com/1200x/de/ce/65/dece65a3c8d7ca67d3d983aa4df5e2fd.jpg"
    ],
    "ata1" => [
        "nome" => "Cristiano Ronaldo",
        "foto" => "https://i.pinimg.com/736x/d4/1f/d6/d41fd69a5cbcb634c59f5fbd3ca05201.jpg"
    ],
    "ata2" => [
        "nome" => "Karim Benzema",
        "foto" => "https://i.pinimg.com/1200x/26/19/15/261915cb0974b908813e075583333fa6.jpg"
    ]
];


function buscarJogador($nomeDigitado) {
    global $jogadores;
    
    $nomeDigitado = trim(strtolower($nomeDigitado));
    
    foreach ($jogadores as $posicao => $dadosJogador) {
        $nomeJogador = strtolower($dadosJogador['nome']);
        

        if ($nomeJogador == $nomeDigitado || 
            strpos($nomeJogador, $nomeDigitado) !== false 
           ) {
            
            return [
                'encontrado' => true,
                'posicao' => $posicao,
                'nome' => $dadosJogador['nome'],
                'foto' => $dadosJogador['foto']
            ];
        }
    }
    
    return ['encontrado' => false];
}


function obterTodosJogadores() {
    global $jogadores;
    return $jogadores;
}
?>