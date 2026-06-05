document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector('.sidebar');
    const contentContainer = document.querySelector('.content-container');

    if (window.innerWidth <= 768) {
        sidebar.classList.add('collapsed');
    }

    if (sidebar.classList.contains('collapsed')) {
        contentContainer.style.marginLeft = '0';
    } else {
        contentContainer.style.marginLeft = '250px';
    }
});

function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const contentContainer = document.querySelector('.content-container');

    sidebar.classList.toggle('collapsed');
    if (sidebar.classList.contains('collapsed')) {
        contentContainer.style.marginLeft = '0';
    } else {
        contentContainer.style.marginLeft = '250px';
    }
}
