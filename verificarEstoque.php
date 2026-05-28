<?php
require_once "funcoes/conexaoBanco.php";

// Obtém os dados do pedido via POST
$data = json_decode(file_get_contents('php://input'), true);
$cod = intval($data['cod']);
$tamanho = $data['tamanho'];

// Consulta a quantidade disponível no estoque para o produto e tamanho
$sql = "SELECT quantidade FROM estoque_tamanho WHERE id_produto = ? AND tamanho = ?";
$stmt = $banco->prepare($sql);
$stmt->bind_param("is", $cod, $tamanho);
$stmt->execute();
$result = $stmt->get_result();

// Verifica se o produto e o tamanho existem no estoque
if ($result->num_rows > 0) {
    $estoque = $result->fetch_object();
    echo json_encode(['quantidade' => $estoque->quantidade]);
} else {
    echo json_encode(['quantidade' => 0]); // Produto ou tamanho não encontrado
}
?>