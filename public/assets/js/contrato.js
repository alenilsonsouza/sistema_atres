const veiculoEl = document.querySelector("#veiculo_id");
const valorConjunto = document.querySelector("#valor_conjunto");
const cotas = document.querySelector("#cotas");

if (veiculoEl && valorConjunto) {
    veiculoEl.addEventListener("change", async (e) => {
        let id = parseFloat(e.target.value);
        let data = await getValorConjunto(id);
        if (data.valor_venda) {
            valorConjunto.value = formatarMoeda(data.valor_venda);
            cotas.value = calculoCota(data.valor_venda);
        } else {
            valorConjunto.value = '';
            cotas.value = '';
        }
    });
}

async function getValorConjunto(veiculo_id) {
    if (veiculo_id >= 1) {
        let r = await getVeiculo(veiculo_id);
        return r;
    }
    return 0;
}

function calculoCota(valor) {
    let cota = 25000;
    let total = parseFloat(valor) / cota;
    return Math.ceil(total);
}

async function getVeiculo(id) {
    try {
        let response = await fetch(`${APP_URL}/api/veiculo/valor/${id}`);

        if (!response.ok) {
            throw new Error(`Erro HTTP: ${response.status}`);
        }

        // Converte a resposta para JSON
        const data = await response.json();

        return data;
    } catch (error) {
        console.error("Falha na requisição:", error);
    }
}
