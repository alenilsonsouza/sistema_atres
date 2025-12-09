const moedaInput = document.querySelectorAll(".moeda");

moedaInput.forEach((item) => {
    item.addEventListener("input", function (e) {
        let value = e.target.value;

        // Remove tudo que não é número
        value = value.replace(/\D/g, "");

        // Remove zeros à esquerda, exceto se for único zero
        value = removeLeadingZeros(value);

        // Se estiver vazio após remoção, define como vazio
        if (value === "") {
            e.target.value = "";
            return;
        }

        // Formata como moeda brasileira
        const formattedValue = formatToBRL(value);
        e.target.value = formattedValue;
    });
});

function removeLeadingZeros(value) {
    // Remove zeros à esquerda, mas mantém pelo menos um zero se for o único caractere
    if (value.length > 1) {
        value = value.replace(/^0+/, "");
        // Se removeu tudo, mantém um zero
        if (value === "") value = "0";
    }
    return value;
}

function formatToBRL(value) {
    // Garante que temos pelo menos 3 dígitos para centavos
    while (value.length < 3) {
        value = "0" + value;
    }

    // Separa parte inteira e decimal
    const integerPart = value.slice(0, -2);
    const decimalPart = value.slice(-2);

    // Formata parte inteira com pontos (apenas se tiver mais de 3 dígitos)
    let formattedInteger = integerPart;
    if (integerPart.length > 3) {
        formattedInteger = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Remove zero à esquerda da parte inteira (exceto se for o único zero)
    if (formattedInteger.length > 1 && formattedInteger.startsWith("0")) {
        formattedInteger = formattedInteger.replace(/^0+/, "");
        if (formattedInteger === "") formattedInteger = "0";
    }

    return `${formattedInteger},${decimalPart}`;
}

// Opcional: Formatar ao perder o foco
/*currencyInput.addEventListener("blur", function (e) {
    let value = e.target.value.replace(/\D/g, "");
    if (!value) {
        e.target.value = "";
        return;
    }

    value = removeLeadingZeros(value);
    e.target.value = formatToBRL(value);
});*/

// Opcional: Remover formatação durante a edição
/*currencyInput.addEventListener("focus", function (e) {
    let value = e.target.value.replace(/\D/g, "");
    if (!value) return;

    value = removeLeadingZeros(value);

    // Garante que temos pelo menos 3 dígitos para centavos
    while (value.length < 3) {
        value = "0" + value;
    }

    const integerPart = value.slice(0, -2);
    const decimalPart = value.slice(-2);

    // Remove zero à esquerda para edição
    let cleanInteger = integerPart;
    if (integerPart.length > 1 && integerPart.startsWith("0")) {
        cleanInteger = integerPart.replace(/^0+/, "");
        if (cleanInteger === "") cleanInteger = "0";
    }

    e.target.value = cleanInteger + "," + decimalPart;
});*/
