(() => {
    document.querySelectorAll(".qty").forEach((wrap) => {
        const input = wrap.querySelector(".qty__input");
        const btnMinus = wrap.querySelector(".qty__btn--minus");
        const btnPlus = wrap.querySelector(".qty__btn--plus");

        const clamp = (v) => Math.max(1, Number.isFinite(v) ? v : 1);

        btnMinus?.addEventListener("click", () => {
            input.value = clamp(parseInt(input.value || "1", 10) - 1);
            input.dispatchEvent(new Event("change"));
        });

        btnPlus?.addEventListener("click", () => {
            input.value = clamp(parseInt(input.value || "1", 10) + 1);
            input.dispatchEvent(new Event("change"));
        });

        input?.addEventListener("change", () => {
            input.value = clamp(parseInt(input.value || "1", 10))
        });
    });
})();