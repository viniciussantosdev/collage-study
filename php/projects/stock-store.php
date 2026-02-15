<?php
$produto1 = [
    "nome" => "Camiseta",
    "quantidade" => 3,
];
$produto2 = [
    "nome" => "Calça",
    "quantidade" => 2,
];
$produto3 = [
    "nome" => "Tênis",
    "quantidade" => 4,
];
foreach ([$produto1, $produto2, $produto3] as $produto){ //o foreach foi usado para guardar os produtos em um array [], e depois colocar todos os produtos em produto, e depois usar o produto para mostrar o nome e a quantidade de cada produto.-+
    echo "Produto: " . $produto['nome'] .  " - Quantidade: " . $produto['quantidade'] . "\n";
    if ($produto['quantidade'] <= 3){
        echo "Produto sem estoque\n";
    } else {
        echo "Produto com estoque OK\n";
    }
}
?>