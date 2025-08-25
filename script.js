const script_do_google = 'https://script.google.com/macros/s/AKfycbwlyC0m6OBjgTN2e0P4Os5OPGCbgSASWoXhZZORPbxQX_1s_tf0OX4fDroMA1cLNJHiaQ/exec';
const dados_do_google = document.forms['atendimento'];

dados_do_google.addEventListener('submit', function (e) {
    e.preventDefault();

    fetch(script_do_google, {
        method: 'POST',
        body: new FormData(dados_do_google)
    })
    .then(response => response.json())
    .then(data => {
        if (data.result === 'success') {
            alert('Dados enviados com sucesso');
            dados_do_google.reset();
        } else {
            alert('Erro ao enviar dados: ' + data.message);
        }
    })
    .catch(error => {
        console.error("Erro:", error);
        alert('Ocorreu um erro ao enviar os dados. Verifique o console para mais detalhes.');
    });
});
