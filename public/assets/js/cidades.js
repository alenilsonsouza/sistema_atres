document.addEventListener('DOMContentLoaded', async () => {

    let cidades = await getCidades(4);
    console.log(cidades);

});

async function getCidades(id) {
    try {
        let response = await fetch(`${APP_URL}/api/cidades/${id}`);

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