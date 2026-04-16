<?php
date_default_timezone_set('America/Sao_Paulo');
$servername = "localhost";
$username = "abinsa49_avaliacao";
$password = "WbC=k;ml[K(s";
$database = "abinsa49_avaliacao";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $form1_recomendacao = $_POST["form01"]["recomendacao"];
    $form2_vendedor = $_POST["form02"]["vendedor"];
    $form2_escritorio = $_POST["form02"]["escritorio"];
    $form3_alexandre = $_POST["form03"]["alexandre"];
    $form4_capacidade = $_POST["form04"]["capacidade"];
    $form5_satisfacao = $_POST["form05"]["satisfacao"];
    $form6_sugestao = $_POST["form06"]["sugestao"];
    $form7_nota = $_POST["form07"]["nota"];
    $form8_portifolio = $_POST["form08"]["portifolio"];
    $form8_orcamento = $_POST["form08"]["orcamento"];
    $form8_atendimento = $_POST["form08"]["atendimento"];
    $form9_sugestao = $_POST["form09"]["sugestao"];
    $created_at = date("d/m/Y");

    $sql = "INSERT INTO form(form1_recomendacao, form02_vendedor, form02_escritorio, form03_alexandre, form04_capacidade, form05_satisfacao, form06_sugestao, form07_nota, form08_portifolio, form08_orcamento, form08_atendimento, form09_sugestao, created_at) VALUES ('$form1_recomendacao','$form2_vendedor','$form2_escritorio','$form3_alexandre','$form4_capacidade','$form5_satisfacao','$form6_sugestao','$form7_nota','$form8_portifolio','$form8_orcamento','$form8_atendimento', '$form9_sugestao','$created_at')";

    if ($conn->query($sql) === TRUE) {
        echo "Dados salvos com sucesso!";
    } else {
        echo "Erro ao salvar dados: " . $conn->error;
    }
}

// Fechando a conexão com o banco de dados
$conn->close();

http_response_code(200);