document.addEventListener('DOMContentLoaded', function () {
    // Código JavaScript que pode ser adicionado aqui
    console.log('Página carregada e pronta!');

    // Exemplo: Inicializa o carrossel Bootstrap
    $('.carousel').carousel({
        interval: 5000 // Tempo de intervalo entre as slides (em milissegundos)
    });

    // Exemplo: Mostrar um alerta ao clicar no botão de contato
    document.querySelector('.btn-outline-light').addEventListener('click', function() {
        alert('Você clicou no botão de contato!');
    });

    // Adicione mais funcionalidades conforme necessário
});
