<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Name | Portfolio</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
    <div class="nav-container">
        <!-- Logo -->
        <div class="nav-logo">
            <span class="logo-text">RA</span>
        </div>
        
        <!-- Navigation Links -->
        <ul class="nav-links">
            <li class="nav-item">
                <a href="#about" class="nav-link">
                    <i class="fas fa-user"></i>
                    <span>About</span>
                    <div class="link-underline"></div>
                </a>
            </li>
            <li class="nav-item">
                <a href="#projects" class="nav-link">
                    <i class="fas fa-code"></i>
                    <span>Projects</span>
                    <div class="link-underline"></div>
                </a>
            </li>
            <li class="nav-item">
                <a href="#skills" class="nav-link">
                    <i class="fas fa-cogs"></i>
                    <span>Skills</span>
                    <div class="link-underline"></div>
                </a>
            </li>
            <li class="nav-item">
                <a href="#contact" class="nav-link">
                    <i class="fas fa-envelope"></i>
                    <span>Contact</span>
                    <div class="link-underline"></div>
                </a>
            </li>
        </ul>
        
        <!-- Mobile Menu Button -->
        <div class="mobile-menu-btn">
            <div class="menu-bar"></div>
            <div class="menu-bar"></div>
            <div class="menu-bar"></div>
        </div>
    </div>
</nav>

   <section class="hero">
    <div class="hero-content">
        <!-- Animated Text -->
        <div class="hero-text">
            <h1 class="hero-title">
                <span class="greeting">Hi, I'm</span>
                <span class="name">Raabee Adhikari</span>
            </h1>
            <div class="typewriter">
                <span class="profession"></span>
            </div>
        </div>
        
        <!-- Call to Action -->
        <a href="#projects" class="cta-button">
            <span>View My Work</span>
            <i class="fas fa-arrow-down"></i>
        </a>
    
    <!-- Decorative Elements -->
    <div class="hero-shapes">
        <div class="shape circle"></div>
        <div class="shape triangle"></div>
        <div class="shape square"></div>
    </div>
</section>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <h2>About Me</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>I'm Raabee Adhikari, a Full Stack Developer with strong expertise in both frontend and backend technologies. While I specialize in Laravel for building robust backend systems, I also enjoy crafting intuitive user interfaces with modern JavaScript frameworks.</p>
                    <p>I'm passionate about crafting efficient and maintainable code, and I thrive on solving complex problems. My goal is to leverage technology to create impactful solutions that enhance user experiences.</p>
                </div>
                <div class="about-image">
                    <img src="{{ asset('images/oo.jpg') }}" alt="Raabee Adhikari">
                </div>
            </div>
        </div>
    </section>

   <!-- Projects Section -->
    <section id="projects">
        <div class="container">
            <h2>My Projects</h2>
            <div class="projects-grid">
                <!-- Project 1 -->
                <div class="project-card1">
                    <img src="images/Ai_Powered.png" alt="Project 1">
                    <div class="project-info">
                        <h3>Ai-Job-Portal</h3>
                        <p>Developed an AI-powered job portal that connects and communicated job seekers with employers.</p>
                        <p class="project-tech">Technologies: Vue.js, HTML5, CSS3</p>
                        <div class="project-links">
                            <a href="#" target="_blank"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                            <a href="#" target="_blank"><i class="fab fa-github"></i> Code</a>
                        </div>
                    </div>
                </div>
               
                <!-- Project 2 -->
                <div class="project-card2">
                    <img src="images/crm.png" alt="Project 2">
                    <div class="project-info">
                        <h3>CRM</h3>
                        <p>Design and developed a customer relationship management system to streamline client interactions.</p>
                        <p class="project-tech">Technologies: Vue.js, HTML5, CSS3</p>
                        <div class="project-links">
                            <a href="#" target="_blank"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                            <a href="#" target="_blank"><i class="fab fa-github"></i> Code</a>
                        </div>
                    </div>
            </div>

                <!-- Project 3 -->
                <div class="project-card3">
                    <img src="images/e-commerce.png" alt="Project 3">
                    <div class="project-info">
                        <h3>E-commerce Website</h3>
                        <p>An end-to-end e-commerce platform featuring secure user accounts, product catalog, shopping cart.</p>
                        <p class="project-tech">Technologies: Vue.js, HTML5, CSS3</p>
                        <div class="project-links">
                            <a href="#" target="_blank"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                            <a href="#" target="_blank"><i class="fab fa-github"></i> Code</a>
                        </div>
                    </div>
                </div>

                <!-- Project 4 -->
                <div class="project-card4">
                    <img src="images/online ordering.png" alt="Project 4">
                    <div class="project-info">
                        <h3>Restaurant Website</h3>
                        <p>Developed a fully functional restaurant website with online reservation and menu management.</p>
                        <p class="project-tech">Technologies: HTML5, CSS3</p>
                        <div class="project-links">
                            <a href="#" target="_blank"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                            <a href="#" target="_blank"><i class="fab fa-github"></i> Code</a>
                        </div>
                    </div>
                </div>

                <!-- Project 5 -->
                <div class="project-card5">
                    <img src="images/todo-app.png" alt="Project 5">
                    <div class="project-info">
                        <h3>Todo App</h3>
                        <p>Developed a task management application to help users organize their tasks efficiently.</p>
                        <p class="project-tech">Technologies: HTML5, CSS3, Vue.js</p>
                        <div class="project-links">
                            <a href="#" target="_blank"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                            <a href="#" target="_blank"><i class="fab fa-github"></i> Code</a>
                        </div>
                    </div>
                </div>

                <!--Project 6-->
                 <div class="project-card6">
                    <img src="images/w3.png" alt="Project 6">
                    <div class="project-info">
                        <h3>W3 Developers</h3>
                        <p>W3 Developers offers a wide range of digital solutions to transform your business.</p>
                        <p class="project-tech">Technologies: PHP, Laravel</p>
                        <div class="project-links">
                            <a href="#" target="_blank"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                            <a href="#" target="_blank"><i class="fab fa-github"></i> Code</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <!-- Skills Section -->
    <section id="skills">
        <div class="container">
            <h2>My Skills</h2>
            <div class="skills-container">
                <div class="skill-category">
                    <h3>Frontend</h3>
                    <ul>
                        <li>HTML5</li>
                        <li>CSS3</li>
                        <li>JavaScript</li>
                        <li>Vue.js</li>
                    </ul>
                </div>
                <!-- Add more skill categories as needed -->
                <div class="skill-category">
                    <h3>Backend</h3>
                    <ul>
                        <li>Laravel</li>
                        <li>PHP</li>
                        <li>MySQL</li>
                        <li>REST APIs</li>
                    </ul>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact">
        <div class="container">
            <h2>Contact Me</h2>
            <form id="contact-form" action="{{ route('messages.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <input type="text" name="name" placeholder="Name" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <textarea name="message" placeholder="Your Message" required></textarea>
                </div>
                <button type="submit" class="btn">Send Message</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; <span id="year"></span> Raabee Adhikari. All rights reserved.</p>
            <div class="social-links">
                <a href="https://github.com/Raabee24" target="_blank"><i class="fab fa-github"></i></a>
                <a href="https://www.linkedin.com/in/raabee/" target="_blank"><i class="fab fa-linkedin"></i></a>
                <a href="https://www.facebook.com/raabee.adhikary" target="_blank"><i class="fab fa-facebook"></i></a>
        </div>
            </div>
    </footer>

    <script src="{{ asset('script.js') }}"></script>
</body>
</html>