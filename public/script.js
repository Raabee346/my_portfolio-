// Set current year in footer
document.getElementById('year').textContent = new Date().getFullYear();

// Mobile Menu Toggle
const menuBtn = document.querySelector('.mobile-menu-btn');
const navLinks = document.querySelector('.nav-links');

if (menuBtn && navLinks) {
    menuBtn.addEventListener('click', () => {
        menuBtn.classList.toggle('active');
        navLinks.classList.toggle('active');
    });
}

// Smooth scrolling for navigation links
document.querySelectorAll('.nav-item a').forEach(link => {
    link.addEventListener('click', function(e) {
        const targetId = this.getAttribute('href');
        if (targetId && targetId.startsWith('#')) {
            e.preventDefault();
            const targetSection = document.querySelector(targetId);
            if (targetSection) {
                targetSection.scrollIntoView({ behavior: 'smooth' });
            }
            // Close mobile menu after click (optional)
            if (menuBtn && navLinks) {
                menuBtn.classList.remove('active');
                navLinks.classList.remove('active');
            }
        }
    });
});

// Active link highlighting
const navItems = document.querySelectorAll('.nav-item');

window.addEventListener('scroll', () => {
    const scrollPos = window.scrollY;

    document.querySelectorAll('section').forEach(section => {
        const sectionTop = section.offsetTop - 100;
        const sectionHeight = section.offsetHeight;
        const sectionId = section.getAttribute('id');

        if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
            navItems.forEach(item => {
                const link = item.querySelector('a');
                if (link) link.classList.remove('active');
                if (link && link.getAttribute('href') === `#${sectionId}`) {
                    link.classList.add('active');
                }
            });
        }
    });
});

// Typewriter Effect with Continuous Animation
const professionTexts = [
    "Full Stack Developer"
];
let currentTextIndex = 0;
const professionElement = document.querySelector('.profession');
let isDeleting = false;
let i = 0;
let typingSpeed = 100; // Normal typing speed
let deletingSpeed = 50; // Faster when deleting

function typeWriter() {
    if (!professionElement) return;
    const currentText = professionTexts[currentTextIndex];
    
    if (isDeleting) {
        // Deleting text
        professionElement.textContent = currentText.substring(0, i - 1);
        i--;
        typingSpeed = deletingSpeed;
    } else {
        // Typing text
        professionElement.textContent = currentText.substring(0, i + 1);
        i++;
        typingSpeed = 100;
    }
    
    // Check if we've finished typing the current text
    if (!isDeleting && i === currentText.length) {
        // Pause at end of text
        typingSpeed = 2000;
        isDeleting = true;
    } else if (isDeleting && i === 0) {
        // Move to next text
        isDeleting = false;
        currentTextIndex = (currentTextIndex + 1) % professionTexts.length;
        typingSpeed = 500; // Pause before typing next text
    }
    
    setTimeout(typeWriter, typingSpeed);
}

// Start animation when page loads
window.addEventListener('load', () => {
    setTimeout(typeWriter, 1000);
    loadProjects();
});

// Fetch projects from backend
async function loadProjects() {
    try {
        const response = await fetch('/api/projects');
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        const projects = await response.json();

        const projectsGrid = document.querySelector('.projects-grid');
        if (projectsGrid) {
            projectsGrid.innerHTML = ''; // Clear existing projects

            projects.forEach(project => {
                const projectCard = document.createElement('div');
                projectCard.className = 'project-card';
                projectCard.innerHTML = `
                    <img src="${project.image_path}" alt="${project.title}">
                    <div class="project-info">
                        <h3>${project.title}</h3>
                        <p>${project.description}</p>
                        <p class="project-tech">${project.technologies}</p>
                        <div class="project-links">
                            ${project.demo_url ? `<a href="${project.demo_url}" target="_blank"><i class="fas fa-external-link-alt"></i> Live Demo</a>` : ''}
                            ${project.github_url ? `<a href="${project.github_url}" target="_blank"><i class="fab fa-github"></i> Code</a>` : ''}
                        </div>
                    </div>
                `;
                projectsGrid.appendChild(projectCard);
            });
        }
    } catch (error) {
        console.error('Error loading projects:', error);
    }
}

// Form submission (AJAX)
const contactForm = document.getElementById('contact-form');
if (contactForm) {
    contactForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = {
            name: this.elements['name'].value,
            email: this.elements['email'].value,
            message: this.elements['message'].value
        };

        try {
            const response = await fetch('/api/contact', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            });

            if (!response.ok) {
                const errorData = await response.json();
                alert(errorData.message || 'There was an error sending your message. Please try again.');
                return;
            }

            const data = await response.json();
            alert(data.message || 'Thank you for your message! I will get back to you soon.');
            this.reset();
        } catch (error) {
            console.error('Error:', error);
            alert('There was an error sending your message. Please try again.');
        }
    });
}