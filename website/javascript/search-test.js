function toggleFilter() {
    const element = document.getElementById('filter');
    const toggleButton = document.querySelector('.collapsible');

    const isActive = element.classList.toggle('active');

    if (toggleButton) {
        toggleButton.setAttribute('aria-expanded', isActive ? 'true' : 'false');
    }
}
