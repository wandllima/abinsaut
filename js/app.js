$("[data-form]").hide()

const form01 = $("[data-form=form01]")
const form02 = $("[data-form=form02]")
const form03 = $("[data-form=form03]")
const form04 = $("[data-form=form04]")
const form05 = $("[data-form=form05]")
const form06 = $("[data-form=form06]")
const form07 = $("[data-form=form07]")
const form08 = $("[data-form=form08]")
const form09 = $("[data-form=form09]")
const data = {}

form01.show()
form01.submit(function(e){
    e.preventDefault()

    let recomendacao = $(this).find("[name=nota]")

    if ( recomendacao.val() !== undefined && recomendacao.val().length ) {
        data.form01 = {
            recomendacao : recomendacao.val()
        }
        form01.hide()
        form02.show()
    }

    console.log(data)
})

form02.submit(function(e){
    e.preventDefault()

    let vendedor = $(this).find("[name=vendendor]:checked")
    let escritorio = $(this).find("[name=escritorio]:checked")

    if ( vendedor.val() !== undefined && escritorio.val() !== undefined) {
        data.form02 = {
            vendedor: vendedor.val(),
            escritorio: escritorio.val()
        }
        form02.hide()
        form03.show()
    }
    console.log(data)
})

form03.submit(function(e){
    e.preventDefault()

    let alexandre = $(this).find("[name=vendedor_alexandre]:checked")

    if ( alexandre.val() !== undefined) {
        data.form03 = {
            alexandre: alexandre.val(),
        }
        form03.hide()
        form04.show()
    }
    console.log(data)
})

form04.submit(function(e){
    e.preventDefault()

    let capacidade = $(this).find("[name=capacidade]:checked")

    if ( capacidade.val() !== undefined) {
        data.form04 = {
            capacidade: capacidade.val(),
        }
        form04.hide()
        form05.show()
    }
    console.log(data)
})

form05.submit(function(e){
    e.preventDefault()

    let satisfacao = $(this).find("[name=satisfacao]:checked")

    if ( satisfacao.val() !== undefined) {
        data.form05 = {
            satisfacao: satisfacao.val(),
        }
        form05.hide()
        form06.show()
    }
    console.log(data)
})

form06.submit(function(e){
    e.preventDefault()

    let sugestao = $(this).find("[name=sugestao]")

    if ( sugestao.val().length ) {
        data.form06 = {
            satisfacao: sugestao.val(),
        }
        form06.hide()
        form07.show()
    }
    console.log(data)
})

form07.submit(function(e){
    e.preventDefault()

    let nota = $(this).find("[name=nota]")

    if ( nota.val() !== undefined ) {
        data.form07 = {
            nota: nota.val(),
        }
        form07.hide()
        form08.show()
    }
    console.log(data)
})

form08.submit(function(e){
    e.preventDefault()

    let portifolio = $(this).find("[name=portifolio]")
    let orcamento = $(this).find("[name=orcamento]")
    let atendimento = $(this).find("[name=atendimento]")

    if ( portifolio.val() !== undefined && orcamento.val() !== undefined  && atendimento.val() !== undefined ) {
        data.form08 = {
            portifolio: portifolio.val(),
            orcamento: orcamento.val(),
            atendimento: atendimento.val(),
        }
        form08.hide()
        form09.show()
    }
    console.log(data)
})

form09.submit(function(e){
    e.preventDefault()

    let sugestao = $(this).find("[name=sugestao]")

    if ( sugestao.val().length ) {
        data.form09 = {
            sugestao: sugestao.val(),
        }
        form09.hide()
    }
    console.log(data)

    $.ajax({
        type: "POST",
        url: './store.php',
        data: data,
        success: (response) => {
            console.log(response)
            window.location.href = "https://abinsaut.com.br/avaliacao/"
        },
    });
})
/*
data.form01 = {
    recomendacao: 1
}
data.form02 = {
    vendedor: 1,
    escritorio: 1
}
data.form03 = {
    alexandre: 1
}
data.form04 = {
    capacidade: 1
}
data.form05 = {
    satisfacao: 1
}
data.form06 = {
    sugestao: "assdasdasdasdasdasdasd"
}
data.form07 = {
    nota: 1
}
data.form08 = {
    portifolio: 1,
    orcamento: 2,
    atendimento: 3
}
data.form09 = {
    sugestao: "assdasdasdasdasdasdasd"
}

$.ajax({
    type: "POST",
    url: './store.php',
    data: data,
    success: (response) => {
        console.log(response)
    },
});
*/
