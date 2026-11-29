<?php
/**
 * JOHN CARLO R. AYANGCO - PERSONAL PROFILE & PORTFOLIO
 * Web Developer at Calayan Educational Foundation Inc. (CEFI)
 */
$page_title = "John Carlo R. Ayangco | Web Developer & IT Specialist";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Official profile portfolio of John Carlo R. Ayangco, Web Developer at Calayan Educational Foundation Inc. (CEFI). Expertise in Web Development, Database Management, Photo & Video Editing, and Microsoft Tools.">
  <meta name="author" content="John Carlo R. Ayangco">
  <title><?php echo $page_title; ?></title>

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="assets/images/header.png">

  <!-- Google Fonts & FontAwesome -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Custom Styles -->
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

  <!-- Ambient Grid Background -->
  <div class="bg-grid-overlay"></div>

  <!-- HEADER / NAVBAR -->
  <header class="header">
    <div class="container nav-container">
      <a href="#hero" class="logo">
        <span class="gradient-text">JCA</span>
        <span class="logo-badge">DEV</span>
      </a>

      <ul class="nav-links">
        <li><a href="#hero" class="nav-link active">Home</a></li>
        <li><a href="#about" class="nav-link">About</a></li>
        <li><a href="#skills" class="nav-link">Skills</a></li>
        <li><a href="#projects" class="nav-link">Projects</a></li>
        <li><a href="#experience" class="nav-link">Experience</a></li>
        <li><a href="#contact" class="nav-link">Contact</a></li>
      </ul>

      <div class="nav-actions">
        <button class="btn btn-outline-cyan" onclick="openPDFModal()">
          <i class="fas fa-file-pdf"></i> View PDF CV
        </button>
        <button class="btn btn-outline-cyan" onclick="openCVModal()">
          <i class="fas fa-file-invoice"></i> CV Summary
        </button>
        <button class="btn btn-primary" onclick="scrollToSection('contact')">
          <i class="fas fa-paper-plane"></i> Get in Touch
        </button>
      </div>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main>
    <!-- HERO SECTION -->
    <section id="hero" class="hero">
      <div class="container">
        <div class="hero-grid">
          
          <!-- Hero Information -->
          <div class="hero-text-content">
            <div class="hero-badge-row">
              <div class="hero-badge-tag">
                <span class="status-dot"></span>
                <span>Available for Web & IT Services</span>
              </div>
              <div class="hero-views-badge" onclick="openViewsModal()" title="View Profile Engagement Analytics">
                <i class="fas fa-eye view-icon"></i>
                <span><strong id="hero-view-count">0</strong> Profile Views</span>
                <span class="pulse-dot"></span>
              </div>
            </div>

            <h1 class="hero-title">
              Hi, I'm <span class="gradient-text">John Carlo</span><br>
              R. Ayangco
            </h1>

            <div class="hero-institution">
              <i class="fas fa-building-columns"></i>
              <span>System and Web Developer at <strong>Calayan Educational Foundation Inc. (CEFI)</strong></span>
            </div>

            <div class="typing-container">
              <span id="typing-text"></span>
            </div>

            <p class="hero-desc">
              Passionate Web Developer specializing in institutional application development, robust database architecture, high-impact photo & video editing, and advanced Microsoft tools solutions.
            </p>

            <!-- Main Interactive Navigation Buttons -->
            <div class="hero-buttons-wrapper">
              <button class="btn btn-primary" onclick="openPDFModal()">
                <i class="fas fa-file-pdf"></i> View PDF CV
              </button>
              <button class="btn btn-secondary" onclick="scrollToSection('projects')">
                <i class="fas fa-laptop-code"></i> Explore Projects
              </button>
              <button class="btn btn-secondary" onclick="scrollToSection('about')">
                <i class="fas fa-user-gear"></i> About Me
              </button>
              <button class="btn btn-secondary" onclick="scrollToSection('skills')">
                <i class="fas fa-layer-group"></i> Skills Matrix
              </button>
              <button class="btn btn-outline-cyan" onclick="openCVModal()">
                <i class="fas fa-address-card"></i> View Profile Summary
              </button>
            </div>

            <!-- Quick References Button Bar -->
            <div class="hero-quick-refs">
              <span class="quick-ref-label"><i class="fas fa-compass"></i> Quick Jump:</span>
              <div class="quick-nav-pills">
                <span class="quick-pill" onclick="scrollToSection('about')">#About</span>
                <span class="quick-pill" onclick="scrollToSection('skills')">#Skills</span>
                <span class="quick-pill" onclick="scrollToSection('projects')">#Projects</span>
                <span class="quick-pill" onclick="scrollToSection('experience')">#Experience</span>
                <span class="quick-pill" onclick="scrollToSection('contact')">#Contact</span>
              </div>
            </div>

          </div>

          <!-- Hero Avatar Card -->
          <div class="hero-avatar-container">
            <div class="glass-card hero-avatar-card">
              <div class="avatar-wrapper">
                <div class="avatar-ring"></div>
                <img src="assets/images/profile.jpg" alt="John Carlo R. Ayangco" class="avatar-img">
              </div>

              <h3>JOHN CARLO AYANGCO</h3>
              <p>Web Developer</p>

              <div class="skill-tags-cloud">
                <span class="tag-badge"><i class="fas fa-code"></i> Web Dev</span>
                <span class="tag-badge"><i class="fas fa-users-gear"></i> User Accounts</span>
                <span class="tag-badge"><i class="fas fa-database"></i> Database</span>
                <span class="tag-badge"><i class="fas fa-video"></i> Media Editing</span>
                <span class="tag-badge"><i class="fas fa-file-excel"></i> MS Office</span>
              </div>

              <div class="avatar-views-banner" onclick="openViewsModal()" title="Click for View Insights & Analytics">
                <i class="fas fa-chart-line"></i>
                <div class="avatar-views-text">
                  <span class="views-num" id="avatar-view-count">0</span>
                  <span class="views-lbl">Total Profile Views</span>
                </div>
                <i class="fas fa-chevron-right views-arrow"></i>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ABOUT ME SECTION -->
    <section id="about" class="section-padding">
      <div class="container">
        <div class="section-header">
          <span class="section-subtitle">01 // Background</span>
          <h2 class="section-title">About <span class="gradient-text">John Carlo</span></h2>
          <p class="section-desc">Dedicated web developer & IT professional driven by technology, innovation, and digital transformation.</p>
        </div>

        <div class="about-grid">
          <div class="glass-card about-card">
            <h3 style="font-size: 1.6rem; margin-bottom: 1rem;">Who I Am</h3>
            <div class="about-text">
              <p>
                I am currently a <strong>Web Developer at Calayan Educational Foundation Inc. (CEFI)</strong>, where I create, optimize, and maintain educational technology portals and system applications that serve students, faculty, and administrative staff.
              </p>
              
              <div class="highlight-box">
                <h4><i class="fas fa-bullseye"></i> Professional Philosophy</h4>
                <p style="margin-bottom: 0; color: var(--text-primary); font-size: 0.95rem;">
                  Blending clean code architecture with creative multimedia design to build efficient, user-centric systems that elevate institutional workflow.
                </p>
              </div>

              <p>
                My expertise spans full-stack web development (PHP, JavaScript, HTML5/CSS3, MySQL), user account & access administration (RBAC), database design and query tuning, professional photo and video post-production editing, as well as productivity automation using advanced Microsoft tools.
              </p>
            </div>
          </div>

          <div class="stats-grid">
            <div class="stat-card">
              <div class="stat-number">CEFI</div>
              <div class="stat-label">Web Developer Position</div>
            </div>
            <div class="stat-card">
              <div class="stat-number">4+</div>
              <div class="stat-label">Core Competency Pillars</div>
            </div>
            <div class="stat-card stat-card-views" onclick="openViewsModal()" title="Click for View Analytics">
              <i class="fas fa-eye stat-icon-top"></i>
              <div class="stat-number" id="about-view-count">0</div>
              <div class="stat-label">Total Profile Views</div>
            </div>
            <div class="stat-card">
              <div class="stat-number">100%</div>
              <div class="stat-label">Commitment to Quality</div>
            </div>
            <div class="stat-card">
              <div class="stat-number">Full</div>
              <div class="stat-label">Stack & Media Capability</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SKILLS MATRIX SECTION -->
    <section id="skills" class="section-padding" style="background: rgba(17, 23, 38, 0.4);">
      <div class="container">
        <div class="section-header">
          <span class="section-subtitle">02 // Technical Skills</span>
          <h2 class="section-title">Skills & <span class="gradient-text">Expertise</span></h2>
          <p class="section-desc">A comprehensive breakdown of my technical toolkit, software proficiencies, and digital media capabilities.</p>
        </div>

        <!-- Skill Category Filter Tabs -->
        <div class="skills-tab-nav">
          <button class="tab-btn active" data-filter="all">
            <i class="fas fa-th-large"></i> All Skills
          </button>
          <button class="tab-btn" data-filter="web">
            <i class="fas fa-code"></i> Web Development
          </button>
          <button class="tab-btn" data-filter="user">
            <i class="fas fa-users-gear"></i> User Accounts
          </button>
          <button class="tab-btn" data-filter="db">
            <i class="fas fa-database"></i> Database Management
          </button>
          <button class="tab-btn" data-filter="media">
            <i class="fas fa-photo-film"></i> Photo & Video Editing
          </button>
          <button class="tab-btn" data-filter="ms">
            <i class="fas fa-table"></i> Microsoft Tools
          </button>
        </div>

        <!-- Skills Grid -->
        <div class="skills-grid">

          <!-- 1. Web Development -->
          <div class="glass-card skill-card" data-category="web">
            <div class="skill-header">
              <div class="skill-icon-box"><i class="fas fa-laptop-code"></i></div>
              <div>
                <div class="skill-title">Web Development</div>
                <span style="font-size: 0.8rem; color: var(--text-muted);">Frontend & Backend</span>
              </div>
            </div>
            <div class="skill-level-bar">
              <div class="skill-fill" data-level="92%"></div>
            </div>
            <ul class="skill-details-list">
              <li>PHP & Server-Side Scripting</li>
              <li>JavaScript (ES6+) & DOM Logic</li>
              <li>HTML5 & Responsive CSS3</li>
              <li>WAMP / Local Web Server Setup</li>
            </ul>
          </div>

          <!-- 2. User Account Management -->
          <div class="glass-card skill-card" data-category="user">
            <div class="skill-header">
              <div class="skill-icon-box"><i class="fas fa-users-gear"></i></div>
              <div>
                <div class="skill-title">User Account Management</div>
                <span style="font-size: 0.8rem; color: var(--text-muted);">Access Control & Identity Admin</span>
              </div>
            </div>
            <div class="skill-level-bar">
              <div class="skill-fill" data-level="94%"></div>
            </div>
            <ul class="skill-details-list">
              <li>User Account Provisioning & Deprovisioning</li>
              <li>Role-Based Access Control (RBAC) Administration</li>
              <li>Password Policy & Credential Security</li>
              <li>Authentication & Identity Verification Systems</li>
              <li>User Access Auditing & Activity Logs</li>
            </ul>
          </div>

          <!-- 3. Database Management -->
          <div class="glass-card skill-card" data-category="db">
            <div class="skill-header">
              <div class="skill-icon-box"><i class="fas fa-database"></i></div>
              <div>
                <div class="skill-title">Database Management</div>
                <span style="font-size: 0.8rem; color: var(--text-muted);">MySQL & SQL Architecture</span>
              </div>
            </div>
            <div class="skill-level-bar">
              <div class="skill-fill" data-level="88%"></div>
            </div>
            <ul class="skill-details-list">
              <li>MySQL Database Administration</li>
              <li>Relational Table Schema Design</li>
              <li>SQL Query Optimization & Join Indexing</li>
              <li>Data Security & Backup Management</li>
              <li>Database Migration & phpMyAdmin</li>
            </ul>
          </div>

          <!-- 3. Photo & Video Editing -->
          <div class="glass-card skill-card" data-category="media">
            <div class="skill-header">
              <div class="skill-icon-box"><i class="fas fa-film"></i></div>
              <div>
                <div class="skill-title">Photo & Video Editing</div>
                <span style="font-size: 0.8rem; color: var(--text-muted);">Post-Production & Multimedia</span>
              </div>
            </div>
            <div class="skill-level-bar">
              <div class="skill-fill" data-level="90%"></div>
            </div>
            <ul class="skill-details-list">
              <li>Adobe Photoshop Image Retouching</li>
              <li>Color Grading & Timeline Assembly</li>
              <li>Social Media & Promo Video Editing</li>
              <li>Graphic Banner & Graphic Layouts</li>
            </ul>
          </div>

          <!-- 4. Microsoft Tools -->
          <div class="glass-card skill-card" data-category="ms">
            <div class="skill-header">
              <div class="skill-icon-box"><i class="fas fa-file-excel"></i></div>
              <div>
                <div class="skill-title">Microsoft Tools</div>
                <span style="font-size: 0.8rem; color: var(--text-muted);">Office Suite Automation</span>
              </div>
            </div>
            <div class="skill-level-bar">
              <div class="skill-fill" data-level="95%"></div>
            </div>
            <ul class="skill-details-list">
              <li>Advanced MS Excel (VLOOKUP, Pivot)</li>
              <li>MS Word Document Design & Merging</li>
              <li>MS PowerPoint Presentation Decks</li>
              <li>MS Access Database Queries</li>
              <li>Office 365 Administrative Tools</li>
            </ul>
          </div>

        </div>
      </div>
    </section>

    <!-- FEATURED PROJECTS SECTION -->
    <section id="projects" class="section-padding">
      <div class="container">
        <div class="section-header">
          <span class="section-subtitle">03 // Featured Works</span>
          <h2 class="section-title">Projects & <span class="gradient-text">Solutions</span></h2>
          <p class="section-desc">Key systems, web solutions, and multimedia projects created and managed.</p>
        </div>

        <div class="projects-grid">

          <!-- Project Card 1 -->
          <div class="glass-card project-card">
            <div class="project-img-wrapper">
              <img src="assets/images/alumnitracking.jpg" alt="CEFI Alumni Tracking System" class="project-img">
              <span class="project-overlay-badge"><i class="fas fa-globe"></i> Web System</span>
            </div>
            <div class="project-body">
              <h3 class="project-title">CEFI Alumni Tracking System</h3>
              <p class="project-desc">A system developed tailored for Calayan Educational Foundation Inc. alumni.</p>
              <div class="project-tech-tags">
                <span class="tech-pill">PHP</span>
                <span class="tech-pill">MySQL</span>
                <span class="tech-pill">JavaScript</span>
                <span class="tech-pill">CSS3</span>
              </div>
              <div class="project-actions">
                <button class="btn btn-primary" onclick="openProjectModal('project1')">
                  <i class="fas fa-up-right-from-square"></i> View Details
                </button>
              </div>
            </div>
          </div>

          <!-- Project Card 2 -->
          <div class="glass-card project-card">
            <div class="project-img-wrapper">
              <img src="assets/images/project_portal.jpg" alt="Database Architecture System" class="project-img">
              <span class="project-overlay-badge"><i class="fas fa-database"></i> Database</span>
            </div>
            <div class="project-body">
              <h3 class="project-title">Database Architecture & Tuning</h3>
              <p class="project-desc">Normalized relational MySQL database structures engineered for fast query retrieval and reliable data security.</p>
              <div class="project-tech-tags">
                <span class="tech-pill">MySQL</span>
                <span class="tech-pill">SQL</span>
                <span class="tech-pill">Optimization</span>
                <span class="tech-pill">PHP</span>
              </div>
              <div class="project-actions">
                <button class="btn btn-primary" onclick="openProjectModal('project2')">
                  <i class="fas fa-up-right-from-square"></i> View Details
                </button>
              </div>
            </div>
          </div>

          <!-- Project Card 3 -->
          <div class="glass-card project-card">
            <div class="project-img-wrapper">
              <img src="assets/images/project_media.jpg" alt="Photo and Video Production" class="project-img">
              <span class="project-overlay-badge"><i class="fas fa-video"></i> Multimedia</span>
            </div>
            <div class="project-body">
              <h3 class="project-title">Photo & Video Editing Reel</h3>
              <p class="project-desc">High-quality post-production video reels, promo videos, graphics, and image retouching for events and media.</p>
              <div class="project-tech-tags">
                <span class="tech-pill">Photoshop</span>
                <span class="tech-pill">Premiere Pro</span>
                <span class="tech-pill">Media Editing</span>
              </div>
              <div class="project-actions">
                <button class="btn btn-primary" onclick="openProjectModal('project3')">
                  <i class="fas fa-up-right-from-square"></i> View Details
                </button>
              </div>
            </div>
          </div>
    </section>

    <!-- EXPERIENCE TIMELINE SECTION -->
    <section id="experience" class="section-padding" style="background: rgba(17, 23, 38, 0.4);">
      <div class="container">
        <div class="section-header">
          <span class="section-subtitle">04 // Career Path</span>
          <h2 class="section-title">Work <span class="gradient-text">Experience</span></h2>
          <p class="section-desc">My professional journey and key institutional achievements.</p>
        </div>

        <div class="timeline">

          <!-- Experience 1 -->
          <div class="timeline-item">
            <div class="timeline-marker"></div>
            <div class="glass-card timeline-content">
              <div class="timeline-header">
                <div>
                  <h3 class="timeline-role">Web Developer</h3>
                  <div class="timeline-company">Calayan Educational Foundation Inc. (CEFI)</div>
                </div>
                <span class="timeline-date">Present Position</span>
              </div>
              <ul class="timeline-bullets">
                <li>Design, develop, and maintain responsive web pages and backend system modules for CEFI.</li>
                <li>Administer user accounts, manage role-based access privileges (RBAC), and oversee secure authentication routines for students, faculty, and staff.</li>
                <li>Manage MySQL database infrastructure, ensuring database optimization, table normalization, and data backup security.</li>
                <li>Produce, edit, and render high-impact photos and videos for institutional promotional material using Photoshop and Premiere Pro.</li>
                <li>Leverage advanced Microsoft tools (Excel formulas, data modeling, Word templates) to enhance administrative efficiency.</li>
                <li>Provide technical support and collaborate with staff to solve digital workflow challenges.</li>
              </ul>
            </div>
          </div>

          <!-- Experience 2 -->
          <div class="timeline-item">
            <div class="timeline-marker" style="border-color: var(--accent-purple); box-shadow: 0 0 10px var(--accent-purple);"></div>
            <div class="glass-card timeline-content">
              <div class="timeline-header">
                <div>
                  <h3 class="timeline-role">IT & Digital Media Specialist</h3>
                  <div class="timeline-company">Freelance & Technical Projects</div>
                </div>
                <span class="timeline-date">Continuous</span>
              </div>
              <ul class="timeline-bullets">
                <li>Developed custom PHP/MySQL web scripts for small-to-medium digital projects.</li>
                <li>Created custom video edits, graphic designs, and photo retouching assets for various clients.</li>
                <li>Provided spreadsheet analytics and custom Microsoft Excel report templates.</li>
              </ul>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="section-padding">
      <div class="container">
        <div class="section-header">
          <span class="section-subtitle">05 // Get In Touch</span>
          <h2 class="section-title">Contact <span class="gradient-text">Me</span></h2>
          <p class="section-desc">Feel free to reach out for web development inquiries, collaboration, or technical solutions.</p>
        </div>

        <!-- CONTACT CHANNELS GRID -->
        <div class="contact-channels-grid">
          
          <!-- 1. Email Channel Card -->
          <div class="glass-card contact-channel-card channel-email">
            <div class="contact-channel-header">
              <div class="channel-icon-box"><i class="fas fa-envelope"></i></div>
              <div>
                <div class="contact-channel-title">Email Address</div>
                <div class="contact-channel-subtitle">Direct Email Inquiry</div>
              </div>
            </div>
            <div class="contact-channel-value">ayangcojohn123@gmail.com</div>
            <a href="mailto:ayangcojohn123@gmail.com" class="btn btn-outline-cyan btn-sm">
              <i class="fas fa-paper-plane"></i> Send Email
            </a>
          </div>

          <!-- 2. Facebook Channel Card -->
          <div class="glass-card contact-channel-card channel-facebook">
            <div class="contact-channel-header">
              <div class="channel-icon-box"><i class="fab fa-facebook-f"></i></div>
              <div>
                <div class="contact-channel-title">Facebook</div>
                <div class="contact-channel-subtitle">Social Profile</div>
              </div>
            </div>
            <div class="contact-channel-value">Carlo Ayangco</div>
            <a href="https://www.facebook.com/ayangcojohncarlo#" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm" style="border-color: rgba(24, 119, 242, 0.4); color: #1877f2;">
              <i class="fab fa-facebook"></i> Visit Facebook Profile
            </a>
          </div>

          <!-- 3. Phone / Mobile Number Channel Card -->
          <div class="glass-card contact-channel-card channel-phone">
            <div class="contact-channel-header">
              <div class="channel-icon-box"><i class="fas fa-phone-flip"></i></div>
              <div>
                <div class="contact-channel-title">Contact Number</div>
                <div class="contact-channel-subtitle">Phone & Mobile Call/SMS</div>
              </div>
            </div>
            <div class="contact-channel-value">09091130119 / 09241305910</div>
            <a href="tel:+639123456789" class="btn btn-secondary btn-sm" style="border-color: rgba(0, 245, 160, 0.4); color: var(--accent-emerald);">
              <i class="fas fa-mobile-screen-button"></i> Call or SMS
            </a>
          </div>

          <!-- 4. LinkedIn Channel Card -->
          <div class="glass-card contact-channel-card channel-linkedin">
            <div class="contact-channel-header">
              <div class="channel-icon-box"><i class="fab fa-linkedin-in"></i></div>
              <div>
                <div class="contact-channel-title">LinkedIn</div>
                <div class="contact-channel-subtitle">Professional Network</div>
              </div>
            </div>
            <div class="contact-channel-value">John Carlo Ayangco</div>
            <a href="https://www.linkedin.com/in/john-carlo-ayangco-644bb6314?utm_source=share_via&utm_content=profile&utm_medium=member_ios" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm" style="border-color: rgba(10, 102, 194, 0.4); color: #0a66c2;">
              <i class="fab fa-linkedin"></i> Connect on LinkedIn
            </a>
          </div>

          <!-- 5. Workplace & Location Card -->
          <div class="glass-card contact-channel-card channel-location" style="grid-column: 1 / -1;">
            <div class="contact-channel-header">
              <div class="channel-icon-box"><i class="fas fa-building-columns"></i></div>
              <div>
                <div class="contact-channel-title">Current Workplace & Location</div>
                <div class="contact-channel-subtitle">Institutional Affiliation</div>
              </div>
            </div>
            <div class="contact-channel-value" style="font-size: 1.05rem;">
              Web Developer @ <strong>Calayan Educational Foundation Inc. (CEFI)</strong> • Lucena City, Quezon Province, Philippines
            </div>
          </div>

        </div>
      </div>
    </section>
  </main>

  <!-- FLOATING QUICK NAVIGATION SWITCHER DOCK -->
  <div class="quick-dock">
    <button class="dock-btn active" data-target="hero" title="Home">
      <i class="fas fa-house"></i> <span>Home</span>
    </button>
    <button class="dock-btn" data-target="about" title="About">
      <i class="fas fa-user"></i> <span>About</span>
    </button>
    <button class="dock-btn" data-target="skills" title="Skills">
      <i class="fas fa-layer-group"></i> <span>Skills</span>
    </button>
    <button class="dock-btn" data-target="projects" title="Projects">
      <i class="fas fa-laptop-code"></i> <span>Projects</span>
    </button>
    <button class="dock-btn" data-target="experience" title="Experience">
      <i class="fas fa-briefcase"></i> <span>Experience</span>
    </button>
    <button class="dock-btn" data-target="contact" title="Contact">
      <i class="fas fa-envelope"></i> <span>Contact</span>
    </button>
  </div>

  <!-- MODAL BACKDROP CONTAINER -->
  <div id="modal-backdrop" class="modal-backdrop">
    <div id="modal-container" class="modal-card">
      <!-- Injected via JavaScript -->
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <div class="footer-socials">
        <a href="mailto:ayangcojohn123@gmail.com" class="social-icon" title="Email"><i class="fas fa-envelope"></i></a>
        <a href="https://www.facebook.com/ayangcojohncarlo#" target="_blank" rel="noopener noreferrer" class="social-icon" title="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="Cellphone Number:09091130119/09241305910" class="social-icon" title="Phone"><i class="fas fa-phone-flip"></i></a>
        <a href="https://www.linkedin.com/in/john-carlo-ayangco-644bb6314?utm_source=share_via&utm_content=profile&utm_medium=member_ios" target="_blank" rel="noopener noreferrer" class="social-icon" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
        <a href="#hero" class="social-icon" title="Top"><i class="fas fa-arrow-up"></i></a>
      </div>
      <div class="footer-views-pill" onclick="openViewsModal()" title="Click for View Analytics">
        <i class="fas fa-eye"></i> <span id="footer-view-count">0</span> Profile Views
      </div>
      <p style="margin-top: 1rem;">&copy; <?php echo date('Y'); ?> <strong>John Carlo R. Ayangco</strong> • Web Developer at Calayan Educational Foundation Inc. (CEFI).</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="assets/js/main.js"></script>
</body>
</html>
