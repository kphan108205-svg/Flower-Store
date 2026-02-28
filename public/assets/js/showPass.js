const toggles = document.querySelectorAll(".form__toggle");
toggles.forEach((btn) => {
    btn.addEventListener("click", () => {
        const input = btn.closest(".form__password")?.querySelector("input");
        if (!input) return;

        const isPassword = input.type === "password";
        input.type = isPassword ? "text" : "password";

        const icon = btn.querySelector("i");
        if (!icon) return;

        icon.classList.toggle("fa-eye-slash", !isPassword);
        icon.classList.toggle("fa-eye", isPassword);
    });
});