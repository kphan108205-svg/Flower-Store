document.addEventListener("DOMContentLoaded", () => {
    const fileInput = document.querySelector("#avatarInput");
    const fileForm = document.querySelector("#avatarForm");

    if (!fileInput) return;

    fileInput.addEventListener("change", (e) => {
        e.preventDefault();
        fileForm.submit();
    })
});