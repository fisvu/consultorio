// Array com os serviços
const servicos = [
    { nome: "Consulta Inicial", preco: 300.00, duracao: 60 },
    { nome: "Retorno", preco: 200.00, duracao: 30 },
    { nome: "Avaliação Psiquiátrica", preco: 400.00, duracao: 90 }
];

// filtra serviços
function filtrarPorPreco(precoMaximo) {
    // Validação: verifica se o valor é válido
    if (precoMaximo <= 0 || isNaN(precoMaximo)) {
        return [];
    }

    let resultado = [];
    for (let i = 0; i < servicos.length; i++) {
        if (servicos[i].preco <= precoMaximo) {
            resultado.push(servicos[i]);
        }
    }
    return resultado;
}

// resultados na tela
function buscarServicos() {
    const valorInput = document.getElementById('filtroPreco').value;
    const precoMaximo = parseFloat(valorInput);
    const divResultado = document.getElementById('resultadoBusca');

    const encontrados = filtrarPorPreco(precoMaximo);

    if (encontrados.length === 0) {
        divResultado.innerHTML = "<p class='text-danger'>Nenhum serviço encontrado dentro desse valor.</p>";
    } else {
        let html = "<ul class='list-group'>";
        for (let i = 0; i < encontrados.length; i++) {
            html += `<li class='list-group-item'>${encontrados[i].nome} - R$ ${encontrados[i].preco.toFixed(2)} (${encontrados[i].duracao} min)</li>`;
        }
        html += "</ul>";
        divResultado.innerHTML = html;
    }
}