function loadCEPs() {
    const cep = document.querySelectorAll(".cep");
    if (cep[0]) {
        cep.forEach((item) => {
            item.addEventListener("keyup", (e) => {
                if (item.value.length == 8) {
                    consultarCEP(item);
                }
            });
        });
    }
}

async function consultarCEP(item) {
    try {
        const response = await fetch(
            `https://viacep.com.br/ws/${item.value}/json/`
        );
        const data = await response.json();

        if (data.erro) {
            alert("CEP não encontrado.");
        } else {
            let pai = item.parentNode.parentNode;
            
            if (pai) {
                pai.querySelector(".logradouro").value = data.logradouro;
                pai.querySelector(".bairro").value = data.bairro;
                pai.querySelector(".cidade").value = data.localidade;
                pai.querySelector(".estado").value = data.uf;
                pai.querySelector(".numero").focus();
                pai.querySelector(".complemento").value = data.complemento;
            } else {
                alert("Não foi possível completar os campos!");
            }
        }
    } catch (error) {
        alert("Erro na consulta. Tente novamente.");
        console.error("Erro:", error);
    }
}

loadCEPs();
