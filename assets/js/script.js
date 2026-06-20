const botaoTema = document.getElementById("tema-btn");

// Ao carregar a página, verifica se o usuário já havia escolhido um tema
// localStorage salva a preferência no navegador mesmo após trocar de página
if (botaoTema) {
    if (localStorage.getItem("tema") === "light") {
        document.body.classList.add("light-mode");
        botaoTema.textContent = "Modo Escuro";
    }

    botaoTema.addEventListener("click", () => {
        document.body.classList.toggle("light-mode");

        if (document.body.classList.contains("light-mode")) {
            botaoTema.textContent = "Modo Escuro";
            localStorage.setItem("tema", "light"); // Salva escolha
        } else {
            botaoTema.textContent = "Modo Claro";
            localStorage.setItem("tema", "dark"); // Salva escolha
        }
    });
}

// Marca link ativo no menu
document.querySelectorAll('.menu a').forEach(link => {
    if (link.href === window.location.href) {
        link.classList.add('active');
    }
});

// Filtro de prazo de entrega — feito 100% no navegador (JavaScript).
// Só existe na página exemplos.php, então só roda se os elementos existirem
// (evita erro de "null" nas outras páginas do site)
const filtroPrazo = document.getElementById('filtroPrazo');

if (filtroPrazo) {
    const cards    = document.querySelectorAll('#gridProdutos .produto-link');
    const msgVazio = document.getElementById('msgVazio');

    function aplicarFiltro() {
        const prazoMax = parseInt(filtroPrazo.value, 10);
        let visiveis = 0;

        cards.forEach(card => {
            const prazoCard = parseInt(card.dataset.prazo, 10);
            const mostrar = (prazoMax === 0) || (prazoCard <= prazoMax);

            card.style.display = mostrar ? '' : 'none';
            if (mostrar) visiveis++;
        });

        msgVazio.style.display = (visiveis === 0) ? 'block' : 'none';
    }

    filtroPrazo.addEventListener('change', aplicarFiltro);
}