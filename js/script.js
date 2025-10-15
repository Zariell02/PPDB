function showDescription(id) {
    const element = document.getElementById(id);
    if (element.classList.contains('d-none')) {
        element.classList.remove('d-none');
    } else {
        element.classList.add('d-none');
    }
    element.classList.toggle('show');
}

function handleClick(event, id) {
    const card = event.currentTarget;
    card.classList.add('card-clicked');
    setTimeout(() => {
        card.classList.remove('card-clicked');
        showDescription(id);
    }, 300); // Durasi animasi (0.3s)
}

document.addEventListener('DOMContentLoaded', () => {
    const burger = document.getElementById('burger');
    const navLinks = document.getElementById('nav-links');
    const logo = document.getElementById('logo');
    const navItems = navLinks.querySelectorAll('li a');

    burger.addEventListener('click', () => {
        navLinks.classList.toggle('active');
    });

    navItems.forEach(item => {
        item.addEventListener('click', () => {
            if (navLinks.classList.contains('active')) {
                navLinks.classList.remove('active');
            }
        });
    });
    window.addEventListener('resize', () => {
        if (window.innerWidth <= 768) {
            logo.style.display = 'none';
            burger.style.display = 'block';
        } else {
            logo.style.display = 'block';
            burger.style.display = 'none';
            navLinks.classList.remove('active');
        }
    });

    // Initial check
    if (window.innerWidth <= 768) {
        logo.style.display = 'none';
        burger.style.display = 'block';
    } else {
        logo.style.display = 'block';
        burger.style.display = 'none';
    }
});

let lastScrollTop = 0;
const navbar = document.querySelector('.navbar');
let navbarHidden = false;
let timeout = null;

window.addEventListener('scroll', function() {
    if (timeout) {
        clearTimeout(timeout);
    }

    timeout = setTimeout(function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > lastScrollTop) {
            // scroll down
            if (!navbarHidden) {
                navbar.style.top = `-${navbar.offsetHeight}px`;
                navbarHidden = true;
            }
        } else {
            // scroll up
            if (navbarHidden) {
                navbar.style.top = '0';
                navbarHidden = false;
            }
        }

        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; // For Mobile or negative scrolling
    }, 100); // Timeout value in milliseconds
});
