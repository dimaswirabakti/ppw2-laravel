// Buttons with data-dialog-open="id" open <dialog id="id">.
document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-dialog-open]');
    if (opener) {
        document.getElementById(opener.dataset.dialogOpen)?.showModal();
        return;
    }

    if (event.target.closest('[data-dialog-close]')) {
        event.target.closest('dialog')?.close();
        return;
    }

    // A click on the backdrop targets the dialog element itself.
    if (event.target instanceof HTMLDialogElement) {
        event.target.close();
    }
});

// Preview an image before it is uploaded.
document.addEventListener('change', (event) => {
    const input = event.target.closest('input[type="file"][data-preview]');
    const preview = input && document.getElementById(input.dataset.preview);
    const file = input?.files[0];

    if (preview && file) {
        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
    }
});

// Show a busy label and block double submits.
document.addEventListener('submit', (event) => {
    const button = event.target.querySelector('button[type="submit"][data-loading-text]');

    if (button && !event.defaultPrevented) {
        button.textContent = button.dataset.loadingText;
        button.setAttribute('aria-disabled', 'true');
        button.classList.add('pointer-events-none', 'opacity-60');
    }
});
