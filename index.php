<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");

$resposta = [
  "mensagem" => "Olá meus amigos",
    "status" => "ok",
    "nome" => "João",
    "time" => "Flamengo"
];

  echo json_encode($resposta);
?>