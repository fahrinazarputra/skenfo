// SKENFO interactive UI helpers
document.addEventListener('DOMContentLoaded', () => {
    // Password visibility toggles
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) {
                return;
            }
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            const showIcon = button.querySelector('[data-eye-show]');
            const hideIcon = button.querySelector('[data-eye-hide]');
            if (showIcon && hideIcon) {
                showIcon.classList.toggle('hidden', isPassword);
                hideIcon.classList.toggle('hidden', !isPassword);
            }
        });
    });

    // Dropdown menus (Aksi, Notifications, etc.)
    const closeAllDropdowns = (except = null) => {
        document.querySelectorAll('[data-dropdown-menu]').forEach((menu) => {
            if (menu !== except) {
                menu.classList.add('hidden');
            }
        });
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-dropdown-trigger]');
        if (trigger) {
            event.preventDefault();
            event.stopPropagation();
            const menuId = trigger.getAttribute('data-dropdown-trigger');
            const menu = document.getElementById(menuId);
            if (menu) {
                const isHidden = menu.classList.contains('hidden');
                closeAllDropdowns(menu);
                menu.classList.toggle('hidden', !isHidden);
            }
            return;
        }
        if (!event.target.closest('[data-dropdown-menu]')) {
            closeAllDropdowns();
        }
    });

    // Modals
    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            const modalId = trigger.getAttribute('data-modal-open');
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            const modal = trigger.closest('[data-modal]');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });

    document.querySelectorAll('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });

    // Mobile sidebar drawer
    const sidebar = document.getElementById('app-sidebar');
    const sidebarBackdrop = document.getElementById('sidebar-backdrop');
    const openSidebarBtn = document.getElementById('open-sidebar-btn');
    const closeSidebarBtn = document.getElementById('close-sidebar-btn');

    const toggleSidebar = (open) => {
        if (!sidebar || !sidebarBackdrop) {
            return;
        }
        sidebar.classList.toggle('-translate-x-full', !open);
        sidebarBackdrop.classList.toggle('hidden', !open);
    };

    if (openSidebarBtn) {
        openSidebarBtn.addEventListener('click', () => toggleSidebar(true));
    }
    if (closeSidebarBtn) {
        closeSidebarBtn.addEventListener('click', () => toggleSidebar(false));
    }
    if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', () => toggleSidebar(false));
    }
});
