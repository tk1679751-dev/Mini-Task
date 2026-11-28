document.addEventListener('DOMContentLoaded', () => {
    const themeButtons = document.querySelectorAll('[data-theme-toggle]');
    const setTheme = (dark) => {
        document.documentElement.classList.toggle('dark', dark);
        localStorage.setItem('minitask-theme', dark ? 'dark' : 'light');
        themeButtons.forEach((button) => {
            button.querySelector('.theme-icon').textContent = dark ? '☀' : '☾';
            button.querySelector('.theme-label').textContent = dark ? 'Light mode' : 'Dark mode';
            button.querySelector('.theme-state').textContent = dark ? 'On' : 'Off';
            button.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
        });
    };
    setTheme(document.documentElement.classList.contains('dark'));
    themeButtons.forEach((button) => button.addEventListener('click', () => {
        setTheme(!document.documentElement.classList.contains('dark'));
    }));

    const openModal = (id) => {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        setTimeout(() => modal.querySelector('input')?.focus(), 80);
    };
    const closeModal = (modal) => {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
    };

    document.querySelectorAll('[data-open-modal]').forEach((button) => {
        button.addEventListener('click', () => openModal(button.dataset.openModal));
    });
    document.querySelectorAll('[data-close-modal]').forEach((button) => {
        button.addEventListener('click', () => closeModal(button.closest('.modal-backdrop')));
    });
    document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (event) => {
            if (event.target === backdrop) closeModal(backdrop);
        });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') document.querySelectorAll('.modal-backdrop.open').forEach(closeModal);
    });

    const search = document.getElementById('task-search');
    const priority = document.getElementById('priority-filter');
    const filterCards = () => {
        const query = (search?.value || '').toLowerCase().trim();
        const selected = priority?.value || 'all';
        document.querySelectorAll('[data-task-card]').forEach((card) => {
            const matchesText = !query || card.dataset.search.includes(query);
            const matchesPriority = selected === 'all' || card.dataset.priority === selected;
            card.style.display = matchesText && matchesPriority ? '' : 'none';
        });
    };
    search?.addEventListener('input', filterCards);
    priority?.addEventListener('change', filterCards);
});
