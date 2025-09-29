<?php
header("Content-Type: application/json; charset=UTF-8");
require 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));

// remove index.php se vier na URL
if ($uri[0] === "index.php") {
    array_shift($uri);
}

// ROTAS PRINCIPAIS
if ($uri[0] === 'cliente') {
    if ($method === 'POST') {
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $pdo->prepare("INSERT INTO clientes (nome, telefone, cpf, placa_carro) VALUES (?, ?, ?, ?)");
        $stmt->execute([$data['nome'], $data['telefone'], $data['cpf'], $data['placa_carro']]);
        echo json_encode(["msg" => "Cliente cadastrado com sucesso"]);
    }

    if ($method === 'PUT' && isset($uri[1])) {
        $id = $uri[1];
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $pdo->prepare("UPDATE clientes SET nome=?, telefone=?, cpf=?, placa_carro=? WHERE id=?");
        $stmt->execute([$data['nome'], $data['telefone'], $data['cpf'], $data['placa_carro'], $id]);
        echo json_encode(["msg" => "Cliente atualizado"]);
    }

    if ($method === 'DELETE' && isset($uri[1])) {
        $id = $uri[1];
        $stmt = $pdo->prepare("DELETE FROM clientes WHERE id=?");
        $stmt->execute([$id]);
        echo json_encode(["msg" => "Cliente removido"]);
    }

    if ($method === 'GET' && isset($uri[1])) {
        $id = $uri[1];
        $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id=?");
        $stmt->execute([$id]);
        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($res ?: ["msg" => "Cliente não encontrado"]);
    }
}

// CONSULTA POR FINAL DA PLACA
if ($uri[0] === 'consulta-final-placa' && isset($uri[1])) {
    $final = $uri[1];
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE RIGHT(placa_carro, 1) = ?");
    $stmt->execute([$final]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
