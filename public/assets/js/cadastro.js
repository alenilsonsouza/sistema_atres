// VARIÁVEIS DOS CAMPOS DE PESSOA FÍSICA E JURÍDICA
const tipoCadastro = document.querySelector("#tipo_cadastro");
let pessoaPF = document.querySelector(".pessoaPF");
let pessoaPJ = document.querySelector(".pessoaPJ");

pessoaPF.style.display = "none";
pessoaPJ.style.display = "none";

// VARIÁVEIS DE ENDEREÇO
const enderecoEl = document.querySelector(".endereco").innerHTML;
let outrosEnderecos = document.querySelector(".outrosEnderecos");
let addEndereco = document.querySelector(".addEndereco");

// VARIÁVEI DE TELEFONE
const telefoneEl = document.querySelector(".telefone").innerHTML;
let outrosTelefones = document.querySelector(".outrosTelefones");
let addTelefone = document.querySelector(".addTelefone");

// VARIÁVEIS DE E-MAIL
const emailEl = document.querySelector(".email").innerHTML;
let outrosEmails = document.querySelector(".outrosEmails");
let addEmail = document.querySelector(".addEmail");

// GERENCIAMENTO DOS CAMPOS DE PESSOA FÍSICA E JURÍDICA
tipoCadastro.addEventListener("change", (e) => {
    carregarInputP(e.target.value);
});

carregarInputP(tipoCadastro.value);

function carregarInputP(tipo) {
    if (tipo == "PF") {
        pessoaPF.style.display = "block";
        pessoaPJ.style.display = "none";
    } else {
        pessoaPF.style.display = "none";
        pessoaPJ.style.display = "block";
    } 
}
function loadMAskDocs() {
    // MÁSCARA QUANDO FOR FORMATO TELEFONE
    let cpfEl = document.querySelector('[name="cpf"]');
    IMask(cpfEl, {
        mask: "000.000.000-00",
    });
    let cnpjEl = document.querySelector('[name="cnpj"]');
    IMask(cnpjEl, {
        mask: "00.000.000/0000-00",
    });
}
loadMAskDocs()
// FIM

// GERENCIAMENTO DE ENDEREÇO
addEndereco.addEventListener("click", () => {
    let div = document.createElement('div');
    div.classList.add('enderecoContentBox');
    div.innerHTML = enderecoEl;
    div.innerHTML += `<a href="javascript:;" class="btn btn-alert link DeleteEndereco">🗑️</a>`;
    outrosEnderecos.appendChild(div);
    //outrosEnderecos.innerHTML += `<a href="javascript:;" class="btn btn-alert link DeleteEndereco">🗑️</a>`;
    loadEnderecos();

    // Veficação do CEP pelo arquivo cep.js
    loadCEPs();
});

function loadEnderecos() {
    let deleteEnderecoEls = document.querySelectorAll(".DeleteEndereco");
    deleteEnderecoEls.forEach((item) => {
        item.addEventListener("click", (e) => {
            if (e.target) {
                if(e.target.previousElementSibling) e.target.previousElementSibling.remove();
                e.target.remove();
            }
            // Verificação do CEP pelo arquivo cep.js
            loadCEPs();
        });
    });
}
loadEnderecos()

// FIM GERENCIAMENTO DE ENDEREÇO

// GERENCIAMENTO DE TELEFONES
addTelefone.addEventListener("click", (e) => {
    let div = document.createElement('div');
    div.classList.add('telefoneContentBox');
    div.innerHTML = telefoneEl;
    div.innerHTML += `<a href="javascript:;" class="btn btn-alert link deleteTelefone">🗑️</a>`;
    outrosTelefones.appendChild(div);
    loadElems(".deleteTelefone");
    loadTelefones();
});
loadElems(".deleteTelefone");

// FUNÇÃO PARA MÁSCARA DE TELEFONE
function loadTelefones() {
    // MÁSCARA QUANDO FOR FORMATO TELEFONE
    let inputsTel = document.querySelectorAll(".tel");
    inputsTel.forEach((item) => {
        let zipMask = IMask(item, {
            mask: "(00) 00000-0000",
        });
    });
}
loadTelefones();

// GERENCIAMENTO DE EMAILS
addEmail.addEventListener("click", (e) => {
    let div = document.createElement('div');
    div.classList.add('emailContentBox');
    div.innerHTML = emailEl;
    div.innerHTML += `<a href="javascript:;" class="btn btn-alert link deleteEmail">🗑️</a>`;
    outrosEmails.appendChild(div);
    loadElems(".deleteEmail");
});
loadElems(".deleteEmail");
// FUNÇÃO AUXIALIAR PARA CARREGAMENTO DOS BOTÕES DE EXCLUSÃO
function loadElems(elems) {
    let deleteTelefone = document.querySelectorAll(elems);
    deleteTelefone.forEach((item) => {
        item.addEventListener("click", (e) => {
            if(e.target.previousElementSibling) e.target.previousElementSibling.remove();
            e.target.remove();
        });
    });
}
