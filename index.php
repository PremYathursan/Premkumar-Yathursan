<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en" dir="ltr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $config['site_name']; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dark-mode.css">
</head>
<body>
    <!-- Scroll to Top Button -->
    <div class="scroll-button">
        <a href="#home"><i class="fas fa-arrow-up"></i></a>
    </div>

    <nav>
        <div class="navbar">
            <div class="logo"><a href="?page=home">Yathursan</a></div>
            <ul class="menu">
                <li><a href="?page=home" class="<?php echo $current_page === 'home' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="?page=home#about">About</a></li>
                <li><a href="?page=home#skills">Skills</a></li>
                <li><a href="?page=home#services">Projects</a></li>
                <li><a href="?page=contact" class="<?php echo $current_page === 'contact' ? 'active' : ''; ?>">Contact</a></li>
                
                <!-- Dark Mode Toggle for Mobile Sidebar -->
                <li class="mobile-dark-toggle">
                    <div class="theme-switch-wrapper">
                        <label class="theme-switch" for="checkbox-mobile">
                            <input type="checkbox" id="checkbox-mobile" />
                            <div class="slider round"></div>
                        </label>
                        <span class="theme-text">Dark Mode</span>
                    </div>
                </li>
                
                <div class="cancel-btn">
                    <i class="fas fa-times"></i>
                </div>
            </ul>
            
            <div class="nav-right">
                <!-- Dark Mode Toggle for Desktop -->
                <div class="desktop-dark-toggle">
                    <div class="theme-switch-wrapper">
                        <label class="theme-switch" for="checkbox-desktop">
                            <input type="checkbox" id="checkbox-desktop" />
                            <div class="slider round"></div>
                        </label>
                        <span class="theme-text">Dark Mode</span>
                    </div>
                </div>
                
                <div class="media-icons">
                    <a href="<?php echo $config['facebook']; ?>" class="social-icon pulse">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="<?php echo $config['linkedin']; ?>" class="social-icon bounce">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="<?php echo $config['github']; ?>" class="social-icon spin">
                        <i class="fab fa-github"></i>
                    </a>
                </div>
            </div>
            
            <div class="menu-btn">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <?php if ($current_page === 'home'): ?>
        <!-- Hero Section -->
        <section class="home" id="home">
            <!-- Animated Background -->
            <div class="animated-bg">
                <div class="shape"></div>
                <div class="shape"></div>
                <div class="shape"></div>
                <div class="shape"></div>
                <div class="shape"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
                <div class="particle"></div>
            </div>
            
            <div class="container">
                <div class="home-content">
                    <div class="left-section">
                        <div class="text-one"><h3><i>Hello,</i></h3></div>
                        <div class="text-two animated-heading">I'm <?php echo $profile['name']; ?></div>
                        <div class="text-three">
                            <div class="typing-container">
                                <span id="typingText" class="typing-text"><?php echo $profile['title']; ?></span>
                            </div>
                        </div>
                        <div class="button">
                            <button class="btn btn-primary" id="downloadCv">Download CV</button>
                            <button class="btn btn-secondary" onclick="location.href='?page=contact'">Let's Talk</button>
                        </div>
                    </div>
                    <div class="right-section">
                        <div class="profile-images">
                            <img src="<?php echo $profile['profile_images']; ?>" alt="<?php echo $profile['name']; ?>">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="about" id="about">
            <div class="container">
                <div class="title"><span>About Me</span></div>
                <div class="about-details">
                    <div class="left">
                        <img src="<?php echo $profile['profile_image']; ?>" alt="<?php echo $profile['name']; ?>">
                    </div>
                    <div class="right">
                        <div class="topic"><?php echo $profile['name']; ?></div>
                        <p><?php echo $profile['bio']; ?></p>
                        <p><?php echo $profile['extended_bio']; ?></p>
                    </div>
                </div>
                
                <!-- Education & Experience -->
                <div class="qualifications">
                    <div class="education">
                        <h3><i class="fas fa-graduation-cap"></i> Education</h3>
                        <div class="timeline">
                            <?php foreach ($education as $edu): ?>
                                <div class="timeline-item">
                                    <div class="timeline-date"><?php echo $edu['period']; ?></div>
                                    <div class="timeline-content">
                                         <?php if($edu['logo']): ?>
                                            <div class="institution-logo">
                                                <img src="<?php echo $edu['logo']; ?>" alt="<?php echo $edu['institution']; ?>" width="40">
                                            </div>
                                        <?php endif; ?>
                                        <h4 class="degree-title"><?php echo $edu['degree']; ?></h4>
                                        <p><?php echo $edu['institution']; ?><?php if($edu['location']): ?>, <?php echo $edu['location']; ?><?php endif; ?></p>
                                        <?php if($edu['specialization']): ?><p><?php echo $edu['specialization']; ?></p><?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="experience">
                    <h3><i class="fas fa-briefcase"></i> Experience</h3>
                    <div class="timeline">
                        <?php foreach ($experience as $exp): ?>
                            <div class="timeline-item">
                                <div class="timeline-date"><?php echo $exp['period']; ?></div>
                                <div class="timeline-content">
                                    <?php if(isset($exp['logo']) && $exp['logo']): ?>
                                        <div class="company-logo">
                                            <img src="<?php echo $exp['logo']; ?>" alt="<?php echo $exp['company']; ?>" width="40">
                                        </div>
                                    <?php endif; ?>
                                    <h4 class="job-title" style="color: #6366f1 !important;"><?php echo $exp['position']; ?></h4>
                                    <p style="color: #6366f1 !important; font-weight: 600;"><?php echo $exp['company']; ?>, <?php echo $exp['location']; ?></p>
                                    <ul class="teaching-roles">
                                        <?php foreach ($exp['responsibilities'] as $resp): ?>
                                            <li style="color: #64748b !important;">
                                                <i class="fas fa-check-circle" style="color: #10b981 !important;"></i> 
                                                <?php echo $resp; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section class="expertise" id="skills">
            <div class="container">
                <div class="title"><span>Skills & Expertise</span></div>
                <p class="expertise-subtitle">Tools & Technologies I Work With</p>
                
                <div class="expertise-grid">
                    <?php foreach ($skills as $category => $skill_list): ?>
                        <div class="skill-category">
                            <div class="category-header">
                                <i class="fas fa-code"></i>
                                <h3><?php echo $category; ?></h3>
                            </div>
                            <div class="skills-list">
                                <?php foreach ($skill_list as $skill): ?>
                                    <div class="skill-item" data-percent="<?php echo $skill['percent']; ?>">
                                        <div class="skill-icon">
                                            <img src="<?php echo $skill['icon']; ?>" alt="<?php echo $skill['name']; ?>">
                                        </div>
                                        <div class="skill-details">
                                            <span><?php echo $skill['name']; ?></span>
                                            <div class="skill-bar">
                                                <div class="skill-level"></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section class="projects" id="services">
            <div class="container">
                <div class="title"><span>My Projects</span></div>
                
                <div class="project-grid">
                    <?php foreach ($projects as $slug => $project): ?>
                        <a href="?page=project&project=<?php echo $slug; ?>" class="project-card">
                            <div class="project-header">
                                <div class="project-icon">
                                    <i class="<?php echo $project['icon']; ?>"></i>
                                </div>
                                <h3 class="project-title"><?php echo $project['title']; ?></h3>
                            </div>
                            <div class="project-content">
                                <p><?php echo $project['short_desc']; ?></p>
                                <div class="project-tech">
                                    <?php foreach ($project['technologies'] as $tech): ?>
                                        <span><?php echo $tech; ?></span>
                                    <?php endforeach; ?>
                                </div>
                                <div class="project-link">View Project <i class="fas fa-arrow-right"></i></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    <?php elseif ($current_page === 'project' && isset($projects[$project_slug])): ?>
        <?php $project = $projects[$project_slug]; ?>
        <!-- Project Detail Page -->
        <div class="project-detail">
            <div class="project-hero">
                <div class="container">
                    <h1><?php echo $project['title']; ?></h1>
                    <p style="font-size: 1.2rem; margin-top: 20px;"><?php echo $project['short_desc']; ?></p>
                    <div class="tech-tags">
                        <?php foreach ($project['technologies'] as $tech): ?>
                            <span class="tech-tag"><?php echo $tech; ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="project-body">
                <div class="project-description">
                    <?php echo $project['full_desc']; ?>
                </div>
                
                <div class="project-section">
                    <h2>Key Features</h2>
                    <div class="features-list">
                        <?php foreach ($project['features'] as $feature): ?>
                            <div class="feature-item">
                                <i class="fas fa-check-circle"></i>
                                <span><?php echo $feature; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="project-section">
                    <h2>Project Screenshots</h2>
                    <div class="project-images">
                        <?php foreach ($project['images'] as $image): ?>
                            <div class="project-img">
                                <img src="<?php echo $image; ?>" alt="<?php echo $project['title']; ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="project-links">
                    <!-- <a href="<?php echo $project['github']; ?>" class="project-btn">
                        <i class="fab fa-github"></i> View on GitHub
                    </a> -->
                    <a href="?page=home#services" class="project-btn back-btn">
                        <i class="fas fa-arrow-left"></i> Back to Projects
                    </a>
                </div>
            </div>
        </div>

    <?php elseif ($current_page === 'contact'): ?>
        <!-- Contact Section -->
        <section class="contact" style="padding-top: 150px; min-height: 100vh;">
            <div class="container">
                <div class="title"><span>Get In Touch</span></div>
                
                <div class="contact-content">
                    <!-- Contact Info -->
                    <div class="contact-info">
                        <div class="info-box">
                            <i class="fas fa-map-marker-alt"></i>
                            <div class="details">
                                <h4><?php echo explode(',', $profile['location'])[0]; ?></h4>
                                <p><?php echo $profile['location']; ?></p>
                            </div>
                        </div>
                        
                        <div class="info-box">
                            <i class="fas fa-envelope"></i>
                            <div class="details">
                                <h4>Email</h4>
                                <p><?php echo $config['email']; ?></p>
                            </div>
                        </div>
                        
                        <div class="info-box">
                            <i class="fas fa-phone-alt"></i>
                            <div class="details">
                                <h4>Phone</h4>
                                <p><?php echo $config['phone']; ?></p>
                            </div>
                        </div>
                        
                        <div class="info-box">
                            <i class="fab fa-whatsapp"></i>
                            <div class="details">
                                <h4>WhatsApp</h4>
                                <p>
                                    <a href="<?php echo $config['whatsapp']; ?>" class="whatsapp-link"><?php echo $config['phone']; ?></a>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Form -->
                    <form class="contact-form" action="https://formsubmit.co/<?php echo $config['email']; ?>" method="POST">
                        <h3>Send Me a Message</h3>
                        
                        <?php if($form_message): ?>
                            <?php echo $form_message; ?>
                        <?php endif; ?>
                        
                        <!-- FormSubmit Configuration -->
                        <input type="hidden" name="_subject" value="New message from portfolio!">
                        <input type="hidden" name="_autoresponse" value="Thank you for contacting me! I'll get back to you soon.">
                        <input type="hidden" name="_template" value="table">
                        
                        <div class="input-box">
                            <input type="text" name="name" placeholder="Full Name" required>
                        </div>
                        
                        <div class="input-box">
                            <input type="email" name="email" placeholder="Email Address" required>
                        </div>
                        
                        <div class="input-box">
                            <input type="text" name="subject" placeholder="Subject">
                        </div>
                        
                        <div class="input-box">
                            <textarea name="message" placeholder="Your Message" required></textarea>
                        </div>
                        
                        <button type="submit" name="contact_submit" class="submit-btn">Send Message</button>
                    </form>
                </div>
            </div>
        </section>

    <?php else: ?>
        <!-- 404 Page -->
        <section style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding-top: 100px;">
            <div style="text-align: center;">
                <h1 style="font-size: 5rem; color: var(--primary);">404</h1>
                <p style="font-size: 1.5rem; margin: 20px 0;">Page Not Found</p>
                <a href="?page=home" class="btn btn-primary">Go Home</a>
            </div>
        </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-links">
                <a href="?page=home" class="footer-link">Home</a>
                <a href="?page=home#about" class="footer-link">About</a>
                <a href="?page=home#skills" class="footer-link">Skills</a>
                <a href="?page=home#services" class="footer-link">Projects</a>
                <a href="?page=contact" class="footer-link">Contact</a>
            </div>
            
            <div class="social-icons">
                <a href="<?php echo $config['facebook']; ?>" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                <a href="<?php echo $config['linkedin']; ?>" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                <a href="<?php echo $config['github']; ?>" class="social-icon"><i class="fab fa-github"></i></a>
                <a href="mailto:<?php echo $config['email']; ?>" class="social-icon"><i class="fas fa-envelope"></i></a>
            </div>
            
            <div class="copyright">
                <span>Crafted by <a href="#" class="developer-link"><?php echo $profile['name']; ?></a> | © <?php echo date('Y'); ?> All Rights Reserved</span>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
    <script src="js/dark-mode.js"></script>
</body>
</html>