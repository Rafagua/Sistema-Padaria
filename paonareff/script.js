const formulario = document.getElementById("formEncomenda");

const produto = document.getElementById("produto");
const quantidade = document.getElementById("quantidade");

const precoUnitario = document.getElementById("precoUnitario");
const precoTotal = document.getElementById("precoTotal");

const mensagemSucesso = document.getElementById("mensagemSucesso");
const erroTipoPedido = document.getElementById("erroTipoPedido");

const telefone = document.getElementById("telefone");
const email = document.getElementById("email");
const data = document.getElementById("data");

const precos = {
    pao_frances: 0.70,
    pao_de_queijo: 3.50,
    sonho_de_creme: 6.00,
    coxinha: 5.00,
    bolo_de_chocolate: 25.00,
    cafe: 4.00
};

function formatarPreco(valor) {
    return valor.toLocaleString("pt-BR", {
        style: "currency",
        currency: "BRL"
    });
}

function calcularPreco() {
    const item = produto.value;
    const qtd = Number(quantidade.value);

    if (item === "outro") {
        precoUnitario.textContent = "Sob consulta";
        precoTotal.textContent = "Sob consulta";
        return;
    }

    if (item === "" || !Object.prototype.hasOwnProperty.call(precos, item)) {
        precoUnitario.textContent = "R$ 0,00";
        precoTotal.textContent = "R$ 0,00";
        return;
    }

    const preco = precos[item];

    precoUnitario.textContent = formatarPreco(preco);

    if (quantidade.value === "" || !Number.isInteger(qtd) || qtd < 1) {
        precoTotal.textContent = "R$ 0,00";
        return;
    }

    const total = preco * qtd;

    precoTotal.textContent = formatarPreco(total);
}

function validarTelefone() {
    const numeros = telefone.value.replace(/\D/g, "");

    return numeros.length === 10 || numeros.length === 11;
}

function validarCampo(campo) {
    let valido = campo.checkValidity();

    if (campo.id === "telefone") {
        valido = valido && validarTelefone();
    }

    if (campo.id === "quantidade") {
        const qtd = Number(campo.value);

        valido = valido && Number.isInteger(qtd) && qtd >= 1;
    }

    if (campo.id === "data" && campo.value !== "") {
        valido = valido && campo.value >= data.min;
    }

    campo.classList.toggle("is-valid", valido);
    campo.classList.toggle("is-invalid", !valido);

    return valido;
}

function validarTipoPedido() {
    const selecionado = document.querySelector(
        'input[name="tipo_pedido"]:checked'
    );

    const radios = document.querySelectorAll(
        'input[name="tipo_pedido"]'
    );

    radios.forEach(function(radio) {
        radio.classList.toggle("is-valid", Boolean(selecionado));
        radio.classList.toggle("is-invalid", !selecionado);
    });

    erroTipoPedido.classList.toggle("d-none", Boolean(selecionado));

    return Boolean(selecionado);
}

function atualizarDataMinima() {
    const hoje = new Date();

    const ano = hoje.getFullYear();
    const mes = String(hoje.getMonth() + 1).padStart(2, "0");
    const dia = String(hoje.getDate()).padStart(2, "0");

    data.min = `${ano}-${mes}-${dia}`;
}

produto.addEventListener("change", function() {
    calcularPreco();

    validarCampo(produto);

    mensagemSucesso.classList.add("d-none");
});

quantidade.addEventListener("input", function() {
    calcularPreco();

    if (quantidade.value !== "") {
        validarCampo(quantidade);
    } else {
        quantidade.classList.remove("is-valid", "is-invalid");
    }

    mensagemSucesso.classList.add("d-none");
});

telefone.addEventListener("input", function() {
    telefone.classList.remove("is-valid", "is-invalid");
    mensagemSucesso.classList.add("d-none");
});

email.addEventListener("input", function() {
    email.classList.remove("is-valid", "is-invalid");
    mensagemSucesso.classList.add("d-none");
});

data.addEventListener("change", function() {
    validarCampo(data);
    mensagemSucesso.classList.add("d-none");
});

formulario.querySelectorAll("input, select, textarea").forEach(function(campo) {
    campo.addEventListener("input", function() {
        mensagemSucesso.classList.add("d-none");
    });

    campo.addEventListener("change", function() {
        mensagemSucesso.classList.add("d-none");
    });
});

atualizarDataMinima();

formulario.addEventListener("submit", function(event) {
    event.preventDefault();

    mensagemSucesso.classList.add("d-none");

    let formularioValido = true;

    const campos = [
        document.getElementById("nome"),
        telefone,
        email,
        produto,
        quantidade,
        data,
        document.getElementById("confirmacao")
    ];

    campos.forEach(function(campo) {
        const valido = validarCampo(campo);

        if (!valido) {
            formularioValido = false;
        }
    });

    const tipoPedidoValido = validarTipoPedido();

    if (!tipoPedidoValido) {
        formularioValido = false;
    }

    if (produto.value === "outro") {
        const observacoes = document.getElementById("observacoes");

        if (observacoes.value.trim() === "") {
            observacoes.classList.add("is-invalid");
            observacoes.classList.remove("is-valid");
            observacoes.setCustomValidity(
                "Especifique o produto nas observações."
            );

            formularioValido = false;
        } else {
            observacoes.classList.remove("is-invalid");
            observacoes.classList.add("is-valid");
            observacoes.setCustomValidity("");
        }
    } else {
        const observacoes = document.getElementById("observacoes");

        observacoes.classList.remove("is-invalid");
        observacoes.setCustomValidity("");
    }

    if (formularioValido) {
        mensagemSucesso.classList.remove("d-none");

        mensagemSucesso.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });
    } else {
        const primeiroCampoInvalido = formulario.querySelector(
            ".is-invalid"
        );

        if (primeiroCampoInvalido) {
            primeiroCampoInvalido.focus();
        }
    }
});