document.addEventListener("DOMContentLoaded", () => {
    const logoutLink = document.querySelector("#logoutLink");
    const logoutForm = document.querySelector("#logoutForm");

    if (!logoutLink || !logoutForm) return;

    logoutLink.addEventListener("click", (e) => {
        e.preventDefault();
        logoutForm.submit();
    });
});