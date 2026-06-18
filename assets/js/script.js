const botaoTema = document.getElementById("tema-btn");

// Ao carregar a página, verifica se o usuário já havia escolhido um tema
// localStorage salva a preferência no navegador mesmo após trocar de página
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

// Marca link ativo no menu
document.querySelectorAll('.menu a').forEach(link => {
    if (link.href === window.location.href) {
        link.classList.add('active');
    }
});