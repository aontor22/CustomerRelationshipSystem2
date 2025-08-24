const currentPage = window.location.pathname.split('/').pop();
const navbarLinks = document.querySelectorAll('.navbar ul li a');

navbarLinks.forEach(link => {
    if (link.getAttribute('href') === currentPage) {
        link.classList.add('active');
    }
});
