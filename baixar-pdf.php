<?php
    $servername = "localhost";
$username = "abinsa49_avaliacao";
$password = "WbC=k;ml[K(s";
$database = "abinsa49_avaliacao";

    $conn = new mysqli($servername, $username, $password, $database);

    if ($conn->connect_error) {
        die("Erro de conexão: " . $conn->connect_error);
    }

    $dados = array();

    $sql = "SELECT * FROM form order by id desc";
    $result = $conn->query($sql);

    // Passo 3: Obter os dados
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $dados[] = $row;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Abinsaut - Avaliação</title>
  <link rel="icon" type="image/x-icon" href="img/favicon.png">
  <!-- Integração do Bootstrap via CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <script src="https://kit.fontawesome.com/e02f5f8475.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Quicksand:wght@400;500;600&family=Signika:wght@500;600&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
</head>
<body>
  <header>
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <img src="img/logo.png">
        </div>
      </div>
    </div>
  </header>


  <div class="container tab">
  <h1>Tabela de Informações</h1>
  <table class="table">
    <thead>
      <tr>
        <th>ID</th>
        <th>Data</th>
        <th>Baixar PDF</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($dados as $dado): ?>
      <tr>
        <td><?= $dado["id"] ?></td>
        <td><?= $dado["created_at"] ?></td>
        <td><a data-json='<?= json_encode($dado) ?>' href="#" data-pdf>PDF</a></td>
      </tr>
    <?php endforeach; ?>
      <!-- Adicione mais linhas conforme necessário -->
    </tbody>
  </table>
</div>


  <!-- Scripts do Bootstrap e dependências -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
  <script >
      window.jsPDF = window.jspdf.jsPDF;
      $("[data-pdf]").click(function (){
          // Criar um novo documento PDF
          const doc = new jsPDF();
          const data = $(this).data('json')

          let y = 35
          let padding = 6
          doc.text(`Relatório de satisfação #${data['id']}`, 70, 20); y += padding;
          doc.setFontSize(12);
          doc.text(`1) Você recomendaria a Abinsaut para um amigo ou familiar? ${data['form1_recomendacao']}`, 10, y); y += padding;
          doc.text(`2) Classifique sua experiência Pré-venda:`, 10, y); y += padding;
          doc.text(`a) Atendimento Vendedor: ${data['form02_vendedor']}`, 20, y); y += padding;
          doc.text(`b) Atendimento Escritorio: ${data['form02_escritorio']}`, 20, y); y += padding;
          doc.text(`3) Classifique o nível de conhecimento transmitido pelo vendedor? ${data['form03_alexandre']}`, 10, y); y += padding;
          doc.text(`4) Como você avaliaria a capacidade do Vendedor de comunicar o produto de forma eficiente? ${data['form04_capacidade']}`, 10, y); y += padding;
          doc.text(`5) Classifique o nível de satisfação com o time de Obra (Equipe de montagem dos painíes)? ${data['form05_satisfacao']}`, 10, y); y += padding;

          let linhas = quebrarTexto("6) Espaço aberto para elogios, críticas, sugestões ou pontos de melhoria em relação ao nosso time em geral?", 90);
          linhas.forEach((linha, index) => {
              y += (index * 5)
              doc.text(linha, 10, y);
          });
          y += padding;

          linhas = quebrarTexto(`Resposta: ${data['form04_capacidade']}`, 90);
          linhas.forEach((linha, index) => {
              y += (index * 5)
              doc.text(linha, 15, y);
          });
          y += padding;

          linhas = quebrarTexto(`7) De 1 a 5, quanto suas expectativas foram atendidas em relação ao serviço realizado em sua residência? ${data['form04_capacidade']}`, 90);
          linhas.forEach((linha, index) => {
              y += (index * 5)
              doc.text(linha, 10, y);
          });
          y += padding;

          doc.text(`8) Avalie sua experiência:`, 10, y);y += padding;
          doc.text(`a) Portifolio da Empresa: ${data['form04_capacidade']}`, 15, y);y += padding;
          doc.text(`b) Orçamento Apresentado: ${data['form04_capacidade']}`, 15, y);y += padding;
          doc.text(`c) Orçamento Apresentado: ${data['form04_capacidade']}`, 15, y);y += padding;

          linhas = quebrarTexto(`9) O que poderia ser melhor na Abinsaut Solar? espaço aberto para críticas ou sugestões sobre toda a jornada do treinamento(Onboarding, experiência e conteúdo)?`, 90);
          linhas.forEach((linha, index) => {
              y += (index * 5)
              doc.text(linha, 10, y);
          });
          y += padding;

          linhas = quebrarTexto(`Resposta: ${data['form04_capacidade']}`, 90);
          linhas.forEach((linha, index) => {
              y += (index * 5)
              doc.text(linha, 15, y);
          });
          y += padding;

          doc.output('dataurlnewwindow', 'download');
      })

      function quebrarTexto(texto, larguraMaxima) {
          let linhas = [];
          let linhaAtual = "";
          let palavras = texto.split(" ");

          palavras.forEach(palavra => {
              let larguraPalavra = palavra.length; // Tamanho da fonte * comprimento da palavra

              if ((linhaAtual + " " + palavra).length <= larguraMaxima) {
                  linhaAtual += (linhaAtual === "" ? "" : " ") + palavra;
              } else {
                  linhas.push(linhaAtual);
                  linhaAtual = palavra;
              }
          });

          linhas.push(linhaAtual); // Adiciona a última linha

          return linhas;
      }
  </script>

</body>
</html>
