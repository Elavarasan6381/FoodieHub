document.querySelectorAll('.order-btn').forEach((button) => {
    button.addEventListener('click', () => {
        button.setAttribute('aria-busy', 'true');
    });
});
