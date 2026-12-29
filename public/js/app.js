document.addEventListener('DOMContentLoaded', function () {
    const pesquisa = document.getElementById('pesquisa');
    const linhas = document.querySelectorAll('#tabela-clientes tr.linha-cliente');

    if (pesquisa) {
        pesquisa.addEventListener('input', function () {
            const texto = pesquisa.value.toLowerCase();

            linhas.forEach(function (linha) {
                const conteudo = linha.innerText.toLowerCase();
                linha.style.display = conteudo.includes(texto) ? '' : 'none';
            });
        });
    }

    document.querySelectorAll('.form-apagar').forEach(function (form) {
        form.addEventListener('submit', function (evento) {
            if (!confirm('Apagar este cliente?')) {
                evento.preventDefault();
            }
        });
    });
});