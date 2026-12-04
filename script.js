const themeToggle = document.getElementById("theme-toggle");
const themeIcon = document.getElementById("theme-icon");

if (themeToggle && themeIcon) {

    const caminhoIcone = themeIcon.getAttribute("src").replace(/[^/]+$/, "");

    function aplicarTema(tema) {

        if (tema === "light") {

            document.body.classList.add("light-mode");

            // Modo claro → sol
            themeIcon.src = caminhoIcone + "icons8-sol-50.png";

        } else {

            document.body.classList.remove("light-mode");

            // Modo escuro → lua
            themeIcon.src = caminhoIcone + "icons8-símbolo-da-lua-48.png";
        }
    }

    // Recupera o tema salvo
    const temaSalvo = localStorage.getItem("theme") || "dark";

    aplicarTema(temaSalvo);

    // Alterna o tema
    themeToggle.addEventListener("click", () => {

        const novoTema =
            document.body.classList.contains("light-mode")
                ? "dark"
                : "light";

        aplicarTema(novoTema);

        localStorage.setItem("theme", novoTema);
    });
}