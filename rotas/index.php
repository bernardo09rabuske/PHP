<?php         
$rota = $_SERVER['REQUEST_METHOD'] . '' . $_SERVER['REQUEST_URI'];
if (!strpos($endpoint, 'caixa')){
    echo "Rota Inválida";
    exit;

}
if ($_SERVER('REquest_METHOD') === 'GET'){
    if ($_SERVER['REQUEST_URI'] === 'GET'){
        echo 'Estou buscando dados do caixa para fechamento';
    }
}
if ($_SERVER('REquest_METHOD') === 'POST'){
    if ($_SERVER['REQUEST_URI'] === '/caixa/fechar'){
        echo 'Mandei fechar o caixa';
    }
}