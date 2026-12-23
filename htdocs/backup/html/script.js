document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const mainContainer = document.getElementById('main-container');
    const toggleButton = document.getElementById('sidebar-toggle');
    const isMobile = window.matchMedia('(max-width: 991.98px)').matches;

    // --- Sidebar Toggle Logic ---
    toggleButton.addEventListener('click', () => {
        if (isMobile) {
            // Mobile: Use 'open' class for visibility
            sidebar.classList.toggle('open');
        } else {
            // Desktop: Use 'collapsed' and 'shifted' classes for layout change
            sidebar.classList.toggle('collapsed');
            mainContainer.classList.toggle('shifted');
        }
    });

    // Close sidebar on body click in mobile view
    if (isMobile) {
        document.body.addEventListener('click', (e) => {
            // If the click is outside the sidebar and the toggle button
            if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && !toggleButton.contains(e.target)) {
                sidebar.classList.remove('open');
            }
        });
    }

    // --- Multidropdown Logic for Bootstrap 5 (Handles nested menus) ---
    document.querySelectorAll('.dropdown-toggle').forEach(element => {
        element.addEventListener('click', function (e) {
            let nextEl = this.nextElementSibling;
            // Close other open submenus when opening a new one
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                if (menu !== nextEl && menu.classList.contains('show')) {
                    menu.classList.remove('show');
                }
            });

            // Handle the nested dropdown
            if (nextEl && nextEl.classList.contains('dropdown-menu')) {
                e.stopPropagation(); // Stop click from propagating up to parent
                if (nextEl.classList.contains('show')) {
                    nextEl.classList.remove('show');
                } else {
                    nextEl.classList.add('show');
                }
            }
        });
    });

    // Close all open dropdowns when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });
});

// Function to simulate a custom alert/modal (used in the HTML)
function showCustomAlert(title, message) {
    document.getElementById('customAlertTitle').textContent = title;
    document.getElementById('customAlertBody').textContent = message;
    const customAlertModal = new bootstrap.Modal(document.getElementById('customAlertModal'));
    customAlertModal.show();
}
