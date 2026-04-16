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

</head>
<body>
<?php include_once('./view/header.php'); ?>
<div class="container centralizado">
    <div class="row">
        <div class="col-lg-12 fade" id="minhaSecao">
            <?php
            for($i = 1; $i <= 9; $i++) {
                include_once("./view/parts/form0$i.php");
            }
            ?>
        </div>
    </div>
</div>

<!-- Scripts do Bootstrap e dependências -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

<script>
    // Adiciona manipuladores de eventos para os botões de seleção
    document.addEventListener("DOMContentLoaded", function() {
        /*
        const btnGroup = document.querySelector('.btn-group');
        const hiddenInput = document.getElementById('nota');

        btnGroup.addEventListener('click', function(event) {
            console.log(event)
          if (event.target.tagName === 'BUTTON') {
            const selectedValue = event.target.value;
            hiddenInput.value = selectedValue; // Atualiza o valor do campo oculto
            // Adiciona a classe 'active' ao botão selecionado e remove de todos os outros
            btnGroup.querySelectorAll('.btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
          }
        });
      */
        $('.btn-group button').click(function() {
            $(this).closest('.btn-group').find('[name=nota]').val($(this).val());
            $(this).closest('.btn-group').find('.btn').removeClass('active')
            $(this).addClass('active');
        });

        // Define o botão selecionado inicialmente como o botão com o valor do campo oculto, se houver
        /*const initialValue = hiddenInput.value;
        if (initialValue) {
            const selectedButton = btnGroup.querySelector(`[value="${initialValue}"]`);
            if (selectedButton) {
                selectedButton.classList.add('active');
            }
        }*/
    });
</script>

<script>
    $(document).ready(function(){
        $('#minhaSecao').addClass('show');
    });
</script>

<script src="./js/app.js"></script>
</body>
</html>
