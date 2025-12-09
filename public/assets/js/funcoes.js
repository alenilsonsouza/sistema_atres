function formatarMoeda(valor) {
    let v = parseFloat(valor)
    return v.toLocaleString('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });
}