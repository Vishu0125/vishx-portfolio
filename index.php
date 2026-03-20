<?php
require_once 'includes/db.php';

// Fetch projects
$projects_sql = "SELECT * FROM projects ORDER BY id ASC";
$projects_res = $conn->query($projects_sql);
$projects = [];
if($projects_res && $projects_res->num_rows > 0) {
    while($row = $projects_res->fetch_assoc()) {
        $projects[] = $row;
    }
}

// Handle Contact Form Submission
$success_msg = "";
$error_msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        if ($stmt->execute()) {
            $success_msg = "Thanks for reaching out! I'll get back to you soon.";
        } else {
            $error_msg = "Something went wrong. Please try again later.";
        }
        $stmt->close();
    } else {
        $error_msg = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VishX | Premium Web Developer Portfolio</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Animated Background -->
<div class="bg-noise"></div>
<div class="bg-blobs">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
</div>
<div class="mouse-glow" id="mouse-glow"></div>

<?php include 'includes/navbar.php'; ?>

<!-- HERO SECTION -->
<section id="hero" class="hero container">
    <div class="hero-content">
        <div class="floating-tags">
            <span class="tag"><i class="fab fa-php"></i> PHP</span>
            <span class="tag"><i class="fab fa-js"></i> JavaScript</span>
            <span class="tag"><i class="fas fa-paint-brush"></i> UI/UX</span>
        </div>
        
        <h1 class="hero-title">Hi, I’m <br><span class="gradient-text gradient-glow">Vishal Baria</span></h1>
        
        <div class="typing-container">
            <span class="typing-prefix">I am a </span>
            <span class="typed-text"></span>
        </div>

        <p class="hero-desc">I turn ideas into clean, functional and visually engaging web experiences. Crafting modern, responsive & user-friendly websites with a high-end feel.</p>
        
        <div class="hero-btns">
            <a href="#projects" class="btn btn-glow">View My Work</a>
            <a href="#contact" class="btn btn-glass">Contact Me</a>
        </div>
    </div>
    <div class="hero-visual">
        <div id="canvas-container"></div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" class="about">
    <div class="container about-grid">
        <div class="about-text glass card">
            <h2>About Me</h2>
            <p>I’m a Computer Science student and a passionate web developer who enjoys building modern and interactive websites.</p>
            <p>I focus on creating clean UI, smooth user experience, and real-world functionality that actually solves problems.</p>
            <p>I’m always learning new technologies and improving my skills to build better and smarter web solutions.</p>
            
            <div class="floating-stats">
                <div class="stat-item">
                    <span class="stat-number">4+</span>
                    <span class="stat-label">Projects</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">6+</span>
                    <span class="stat-label">Technologies</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">Always 🚀</span>
                    <span class="stat-label">Learning</span>
                </div>
            </div>
        </div>

        <div class="skills-container card glass">
            <h3>My Skills</h3>
            <div class="skills">
                <div class="skill">
                    <div class="skill-info">
                        <span><i class="fab fa-html5"></i> Frontend (HTML, CSS, JS, Bootstrap)</span>
                        <span class="skill-percent">90%</span>
                    </div>
                    <div class="progress-bar glow-bar"><div class="progress" style="width: 90%; background: linear-gradient(90deg, #8b5cf6, #06b6d4);"></div></div>
                </div>
                <div class="skill">
                    <div class="skill-info">
                        <span><i class="fab fa-php"></i> Backend (PHP, MySQL)</span>
                        <span class="skill-percent">85%</span>
                    </div>
                    <div class="progress-bar glow-bar"><div class="progress" style="width: 85%; background: linear-gradient(90deg, #3b82f6, #8b5cf6);"></div></div>
                </div>
                <div class="skill">
                    <div class="skill-info">
                        <span><i class="fas fa-desktop"></i> UI/UX & Responsive Design</span>
                        <span class="skill-percent">80%</span>
                    </div>
                    <div class="progress-bar glow-bar"><div class="progress" style="width: 80%; background: linear-gradient(90deg, #10b981, #3b82f6);"></div></div>
                </div>
                <div class="skill">
                    <div class="skill-info">
                        <span><i class="fas fa-magic"></i> Animation</span>
                        <span class="skill-percent">70%</span>
                    </div>
                    <div class="progress-bar glow-bar"><div class="progress" style="width: 70%; background: linear-gradient(90deg, #f59e0b, #ed8936);"></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PROJECTS SECTION -->
<section id="projects" class="projects">
    <div class="container">
        <h2 class="section-title">Case Studies</h2>
        <div class="projects-masonry">
            <?php foreach($projects as $index => $proj): ?>
                <?php 
                    $img = htmlspecialchars($proj['image']);
                    
                    // Dynamically map newly cropped custom icons if they exist locally
                    if(stripos($proj['title'], 'PocketTrip') !== false && file_exists("assets/images/pockettrip_icon.png")) $img = "assets/images/pockettrip_icon.png";
                    else if(stripos($proj['title'], 'MediSlot') !== false && file_exists("assets/images/medislot_icon.png")) $img = "assets/images/medislot_icon.png";
                    else if(stripos($proj['title'], 'Inventory') !== false && file_exists("assets/images/inventory_icon.png")) $img = "assets/images/inventory_icon.png";
                    else if(stripos($proj['title'], 'Hardware') !== false && file_exists("assets/images/hardware_icon.png")) $img = "assets/images/hardware_icon.png";
                    
                    else if(stripos($img, 'placeholder') !== false) {
                        // Unsplash Fallbacks
                        if(stripos($proj['title'], 'PocketTrip') !== false) $img = "https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&q=80&w=800&h=500";
                        else if(stripos($proj['title'], 'MediSlot') !== false) $img = "https://images.unsplash.com/photo-1576091160550-2173ff9e5eb3?auto=format&fit=crop&q=80&w=800&h=400";
                        else if(stripos($proj['title'], 'Inventory') !== false) $img = "https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&q=80&w=800&h=400";
                        else if(stripos($proj['title'], 'Hardware') !== false) $img = "https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&q=80&w=800&h=400";
                    }
                    $projects[$index]['display_image'] = $img;
                ?>
                <div class="project-card glass">
                    <div class="project-img-wrapper">
                        <img src="<?= $img ?>" alt="<?= htmlspecialchars($proj['title']) ?>" class="project-img">
                        <div class="project-overlay">
                            <div class="overlay-buttons">
                                <button class="btn btn-glow view-details-btn" data-index="<?= $index ?>"><i class="fas fa-eye"></i> View Details</button>
                            </div>
                        </div>
                    </div>
                    <div class="project-content">
                        <h3><?= htmlspecialchars($proj['title']) ?></h3>
                        <div class="proj-desc-box"><p><?= nl2br(htmlspecialchars(strlen($proj['description']) > 110 ? substr($proj['description'], 0, 110) . '...' : $proj['description'])) ?></p></div>
                        <div class="tech-stack">
                            <?php 
                                $techs = explode(',', $proj['tech_stack']);
                                foreach($techs as $tech): 
                            ?>
                                <span class="badge neon-border"><?= htmlspecialchars(trim($tech)) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- SERVICES SECTION -->
<section id="services" class="services">
    <div class="container">
        <h2 class="section-title">My Services</h2>
        <div class="services-grid advanced">
            <div class="service-card glass neon-hover">
                <div class="service-icon-wrapper"><i class="fas fa-laptop-code service-icon"></i></div>
                <h3>Website Development</h3>
                <p>Full website creation. Building structured, responsive, and robust websites from scratch.</p>
            </div>
            <div class="service-card glass neon-hover">
                <div class="service-icon-wrapper"><i class="fas fa-mobile-alt service-icon"></i></div>
                <h3>Responsive Design</h3>
                <p>Mobile-friendly layouts that ensure your site looks perfect on any device size.</p>
            </div>
            <div class="service-card glass neon-hover">
                <div class="service-icon-wrapper"><i class="fas fa-paint-brush service-icon"></i></div>
                <h3>UI/UX Design</h3>
                <p>Modern and clean interfaces focused on delivering an elegant and engaging user journey.</p>
            </div>
            <div class="service-card glass neon-hover">
                <div class="service-icon-wrapper"><i class="fas fa-server service-icon"></i></div>
                <h3>Custom Projects</h3>
                <p>Building tailored web applications for unique business needs.</p>
            </div>
            <div class="service-card glass neon-hover">
                <div class="service-icon-wrapper"><i class="fas fa-search-dollar service-icon"></i></div>
                <h3>SEO Optimization</h3>
                <p>Enhance your online visibility and drive organic traffic through proven SEO strategies.</p>
            </div>
            <div class="service-card glass neon-hover">
                <div class="service-icon-wrapper"><i class="fas fa-cloud-upload-alt service-icon"></i></div>
                <h3>Hosting & Maintenance</h3>
                <p>Reliable server deployment and continuous maintenance so your site runs flawlessly 24/7.</p>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section id="contact" class="contact">
    <div class="container contact-container">
        <h2 class="section-title">Get In Touch</h2>
        <p class="contact-sub">Have a project idea or need a website? Feel free to reach out — I’d love to work with you.</p>
        
        <?php if($success_msg): ?>
            <div class="alert-success glow-success"><?= $success_msg ?></div>
        <?php endif; ?>
        <?php if($error_msg): ?>
            <div class="alert-success glow-error" style="background: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid #f87171;"><?= $error_msg ?></div>
        <?php endif; ?>

        <form action="index.php#contact" method="POST" class="glass contact-form">
            <div class="form-group floating-label-group">
                <input type="text" name="name" id="name" class="form-control" autocomplete="off" required>
                <label for="name" class="floating-label">Your Name</label>
            </div>
            <div class="form-group floating-label-group">
                <input type="email" name="email" id="email" class="form-control" autocomplete="off" required>
                <label for="email" class="floating-label">Your Email</label>
            </div>
            <div class="form-group floating-label-group">
                <textarea name="message" id="message" class="form-control" autocomplete="off" required></textarea>
                <label for="message" class="floating-label">Your Message</label>
            </div>
            <button type="submit" name="submit_contact" class="btn btn-glow submit-btn">
                <span>Send Message</span> <i class="fas fa-paper-plane" style="margin-left:0.5rem;"></i>
            </button>
        </form>
    </div>
</section>

<!-- Project Detail Modal -->
<div class="project-modal-overlay" id="project-modal">
    <div class="project-modal-content glass">
        <button class="modal-close" id="modal-close">&times;</button>
        <div class="modal-grid">
            <div class="modal-img-container">
                <img src="" alt="Project" id="modal-img">
            </div>
            <div class="modal-info">
                <h3 id="modal-title" style="font-size:2rem; margin-bottom:1rem; color:var(--accent-color);"></h3>
                <div id="modal-tech" class="tech-stack" style="margin-bottom:1.5rem;"></div>
                <p id="modal-desc" style="font-size:1.1rem; line-height:1.7; color:var(--text-muted);"></p>
                <div class="modal-actions" style="margin-top:2rem; display:flex; gap:1rem;">
                    <a href="#" id="modal-demo" class="btn btn-glow" target="_blank"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                    <a href="#" id="modal-code" class="btn btn-glass" target="_blank"><i class="fab fa-github"></i> Code</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const allProjectsData = <?= json_encode($projects) ?>;
</script>

<?php include 'includes/footer.php'; ?>

</body>
</html>
