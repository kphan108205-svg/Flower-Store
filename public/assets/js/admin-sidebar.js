document.addEventListener('DOMContentLoaded', () => {
    const collapseBtn = document.querySelector(".admin-topbar__toggle");
    const collapse = document.querySelector(".admin__app");

    if (!collapseBtn || !collapse) return;

    collapseBtn.addEventListener("click", () => {
        if (collapse.classList.contains("is-sidebar-collapsed")) {
            collapse.classList.remove("is-sidebar-collapsed");
        } else {
            collapse.classList.add("is-sidebar-collapsed");
        }
    });
});