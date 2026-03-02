document.addEventListener("DOMContentLoaded", () => {
    const chat = document.querySelector(".chat");
    const fab = chat.querySelector(".chat__fab");
    const closeBtn = chat.querySelector(".chat__close");

    fab.addEventListener("click", () =>  {
        if (chat.classList.contains("is-open")) {
            chat.classList.remove("is-open");
        } else {
            chat.classList.add("is-open");
        }
    });

    closeBtn.addEventListener("click", () => {
        chat.classList.remove("is-open");
    });
});