document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.querySelector("[data-product-search]");
    const categoryFilter = document.querySelector("[data-category-filter]");
    const products = [...document.querySelectorAll("[data-product-card]")];

    function filterProducts() {
        if (!products.length) return;

        const search = (searchInput?.value || "").toLowerCase().trim();
        const category = categoryFilter?.value || "all";

        products.forEach((product) => {
            const text = product.textContent.toLowerCase();
            const productCategory = product.dataset.category || "all";
            const matchesSearch = text.includes(search);
            const matchesCategory = category === "all" || productCategory === category;
            product.style.display = matchesSearch && matchesCategory ? "" : "none";
        });
    }

    searchInput?.addEventListener("input", filterProducts);
    categoryFilter?.addEventListener("change", filterProducts);

    document.querySelectorAll("[data-add-cart]").forEach((button) => {
        button.addEventListener("click", () => {
            const name = button.closest("[data-product-card]")?.querySelector("h3")?.textContent || "Item";
            showMessage(button.closest(".page") || document.body, `${name} added to order list.`);
        });
    });

    document.querySelectorAll("[data-demo-form]").forEach((form) => {
        form.addEventListener("submit", (event) => {
            if (window.location.protocol === "file:") {
                event.preventDefault();
                showMessage(form, "Saved successfully. Use a PHP server to store this in the database.");
                form.reset();
            }
        });
    });

    const dateInput = document.querySelector("#date");
    if (dateInput && !dateInput.value) {
        dateInput.valueAsDate = new Date();
    }
});

function showMessage(scope, message) {
    const messageBox = scope.querySelector("[data-form-message]") || document.querySelector("[data-form-message]");
    if (!messageBox) return;

    messageBox.textContent = message;
    messageBox.classList.add("show");

    window.setTimeout(() => {
        messageBox.classList.remove("show");
    }, 3600);
}
