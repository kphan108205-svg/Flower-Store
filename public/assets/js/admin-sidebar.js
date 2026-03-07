const collapse = document.querySelector(".admin__app");

collapse.addEventListener("click", () => {
    if (collapse.classList.contains("is-sidebar-collapsed")) {
        collapse.classList.remove("is-sidebar-collapsed");
    } else {
        collapse.classList.add("is-sidebar-collapsed");
    }
});
