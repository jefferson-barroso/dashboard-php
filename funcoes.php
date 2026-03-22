<?php

$produtos = [
    ["nome" => "Pizza Calabresa", "preco" => 35.5, "vendas" => 200],
    ["nome" => "Hambúrguer", "preco" => 25.0, "vendas" => 100],
    ["nome" => "Refrigerante", "preco" => 8.0, "vendas" => 50],
    ["nome" => "Batata Frita", "preco" => 15.0, "vendas" => 300]
];


function formatarMoeda($valor) {
    return "R$ " . number_format($valor, 2, ',', '.');
}

function analisarDesempenho($vendaItem, $faturamentoTotal) {
    if ($faturamentoTotal == 0) {
        return "Sem dados";
    }

    $percentual = ($vendaItem / $faturamentoTotal) * 100;

    if ($percentual < 10) {
        return "ALERTA: Baixa Conversão";
    } else {
        return "Produto Estrela";
    }
}


function gerarCardHTML($nome, $preco, $mensagemBI) {
    $nomeSeguro = htmlspecialchars($nome);

    $html = "<div style='
        border: 1px solid #ccc;
        padding: 10px;
        margin: 10px;
        border-radius: 8px;
        width: 200px;
        font-family: Arial;
    '>";

    $html .= "<h3>{$nomeSeguro}</h3>";
    $html .= "<p>Preço: {$preco}</p>";
    $html .= "<p><strong>{$mensagemBI}</strong></p>";

    $html .= "</div>";

    return $html;
}

$faturamentoTotal = 0;

foreach ($produtos as $produto) {
    $faturamentoTotal += $produto["vendas"] * $produto["preco"];
}

echo "<div style='display:flex; flex-wrap:wrap;'>";

foreach ($produtos as $produto) {
    $nome = $produto["nome"];
    $preco = $produto["preco"];
    $vendas = $produto["vendas"];

    $faturamentoItem = $vendas * $preco;

    $precoFormatado = formatarMoeda($preco);
    $mensagem = analisarDesempenho($faturamentoItem, $faturamentoTotal);

    echo gerarCardHTML($nome, $precoFormatado, $mensagem);
}

echo "</div>";



?>