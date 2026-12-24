// Build and show the confirmation popup for the selected book.
function showDeletePopup(bookId) {
    document.getElementById("delete-popup")?.remove();

    const overlay = document.createElement("div");
    overlay.id = "delete-popup";
    overlay.className = "fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-3 sm:p-6";

    const dialog = document.createElement("section");
    dialog.className = "w-full max-w-md rounded-2xl border-2 border-[var(--color-gold)] bg-[var(--color-cream-light)] p-6 text-[var(--color-text)] shadow-xl";
    dialog.setAttribute("role", "dialog");
    dialog.setAttribute("aria-modal", "true");
    dialog.setAttribute("aria-labelledby", "delete-popup-title");

    const title = document.createElement("h2");
    title.id = "delete-popup-title";
    title.className = "mb-4 text-2xl font-bold flex justify-center";
    title.textContent = "Confirm deletion";

    // This form sends the selected book ID to PHP as $_POST['id'].
    const form = document.createElement("form");
    form.method = "post";
    form.action = "books.php";

    const idInput = document.createElement("input");
    idInput.type = "hidden";
    idInput.name = "id";
    idInput.value = bookId;

    const message = document.createElement("p");
    message.className = "flex justify-center mb-6";
    message.textContent = `Are you sure you want to delete book ?`;

    const footer = document.createElement("div");
    footer.className = "flex justify-center gap-3";

    const cancelButton = document.createElement("button");
    cancelButton.type = "button";
    cancelButton.className = "rounded-lg border-2 border-[var(--color-gold)] px-4 py-2";
    cancelButton.textContent = "Cancel";
    cancelButton.addEventListener("click", () => overlay.remove());

    const deleteButton = document.createElement("button");
    deleteButton.type = "submit";
    deleteButton.className = "rounded-lg border-2 border-red-900 bg-red-900 px-4 py-2 text-white";
    deleteButton.textContent = "Delete";

    footer.append(cancelButton, deleteButton);
    form.append(idInput, message, footer);
    dialog.append(title, form);
    overlay.append(dialog);
    document.body.append(overlay);
}

// Read the ID from the clicked Delete button and open the popup.
document.addEventListener("click", (event) => {
    const button = event.target.closest("button.delete");
    if (!button) return;

    event.preventDefault();
    showDeletePopup(button.value);
});
