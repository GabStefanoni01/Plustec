const express = require('express');
const fs = require('fs');
const app = express();
const port = 3000;

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Rota para servir a página HTML do formulário
app.get('/', (req, res) => {
    res.sendFile(__dirname + '/index.html');
});

// Rota para receber os dados do formulário e salvar no arquivo JSON
app.post('/salvar-dados', (req, res) => {
    const formData = req.body;

    // Lê o arquivo JSON atual, se existir
    let jsonData = [];
    try {
        const data = fs.readFileSync('dados-formulario.json', 'utf8');
        if (data) {
            jsonData = JSON.parse(data);
        }
    } catch (err) {
        console.error('Erro ao ler o arquivo JSON:', err);
    }

    // Adiciona os novos dados ao array existente
    jsonData.push(formData);

    // Converte para JSON formatado
    const jsonString = JSON.stringify(jsonData, null, 2);

    // Escreve os dados no arquivo JSON
    fs.writeFile('dados-formulario.json', jsonString, 'utf8', (err) => {
        if (err) {
            console.error('Erro ao salvar os dados:', err);
            res.status(500).json({ message: 'Erro ao salvar os dados' });
        } else {
            console.log('Dados salvos com sucesso');
            res.json({ message: 'Dados salvos com sucesso' });
        }
    });
});

app.listen(port, () => {
    console.log(`Servidor rodando em http://localhost:${port}`);
});
