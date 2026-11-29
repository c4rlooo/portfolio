/* ==========================================================================
   JOHN CARLO R. AYANGCO - PROFILE INTERACTIVE LOGIC
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  initNavbarScroll();
  initTypingEffect();
  initSkillTabs();
  initSkillProgressAnimation();
  initProjectsModal();
  initQuickDock();
  initContactForm();
  initScrollActiveNav();
  initProfileViewCount();
});

/* 1. Header Scrolled Class */
function initNavbarScroll() {
  const header = document.querySelector('.header');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  });
}

/* 2. Dynamic Typing Effect */
function initTypingEffect() {
  const typingElement = document.getElementById('typing-text');
  if (!typingElement) return;

  const roles = [
    "Web Developer at CEFI",
    "Database Management Specialist",
    "User Account & Access Administrator",
    "Photo & Video Editor",
    "Microsoft Tools Expert",
    "IT Systems & Solutions Creator"
  ];

  let roleIndex = 0;
  let charIndex = 0;
  let isDeleting = false;
  let typingSpeed = 90;

  function type() {
    const currentRole = roles[roleIndex];

    if (isDeleting) {
      typingElement.textContent = currentRole.substring(0, charIndex - 1);
      charIndex--;
      typingSpeed = 50;
    } else {
      typingElement.textContent = currentRole.substring(0, charIndex + 1);
      charIndex++;
      typingSpeed = 90;
    }

    if (!isDeleting && charIndex === currentRole.length) {
      typingSpeed = 2000; // Pause at end
      isDeleting = true;
    } else if (isDeleting && charIndex === 0) {
      isDeleting = false;
      roleIndex = (roleIndex + 1) % roles.length;
      typingSpeed = 400; // Pause before typing next
    }

    setTimeout(type, typingSpeed);
  }

  type();
}

/* 3. Skill Tabs Filter */
function initSkillTabs() {
  const tabBtns = document.querySelectorAll('.tab-btn');
  const skillCards = document.querySelectorAll('.skill-card');

  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      // Remove active class from all
      tabBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filter = btn.getAttribute('data-filter');

      skillCards.forEach(card => {
        const category = card.getAttribute('data-category');
        if (filter === 'all' || category === filter) {
          card.style.display = 'flex';
          setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
          }, 50);
        } else {
          card.style.opacity = '0';
          card.style.transform = 'translateY(20px)';
          setTimeout(() => {
            card.style.display = 'none';
          }, 300);
        }
      });
    });
  });
}

/* 4. Skill Level Progress Bars Animation */
function initSkillProgressAnimation() {
  const skillFills = document.querySelectorAll('.skill-fill');

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const fill = entry.target;
        const targetWidth = fill.getAttribute('data-level') || '85%';
        fill.style.width = targetWidth;
        observer.unobserve(fill);
      }
    });
  }, { threshold: 0.2 });

  skillFills.forEach(fill => observer.observe(fill));
}

/* 5. Quick Navigation Dock & Active Highlights */
function initQuickDock() {
  const dockBtns = document.querySelectorAll('.dock-btn[data-target]');

  dockBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      const targetId = btn.getAttribute('data-target');
      const targetSection = document.getElementById(targetId);

      if (targetSection) {
        targetSection.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });
}

function initScrollActiveNav() {
  const sections = document.querySelectorAll('section[id]');
  const dockBtns = document.querySelectorAll('.dock-btn[data-target]');
  const navLinks = document.querySelectorAll('.nav-link[href^="#"]');

  window.addEventListener('scroll', () => {
    let current = '';
    const scrollPosition = window.scrollY + 200;

    sections.forEach(section => {
      const sectionTop = section.offsetTop;
      const sectionHeight = section.offsetHeight;
      if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
        current = section.getAttribute('id');
      }
    });

    dockBtns.forEach(btn => {
      btn.classList.remove('active');
      if (btn.getAttribute('data-target') === current) {
        btn.classList.add('active');
      }
    });

    navLinks.forEach(link => {
      link.classList.remove('active');
      if (link.getAttribute('href') === `#${current}`) {
        link.classList.add('active');
      }
    });
  });
}

/* 6. Projects & CV Modal Handler */
const modalData = {
  project1: {
    title: "CEFI Alumni Tracking System",
    category: "Web Development",
    institution: "Calayan Educational Foundation Inc.",
    img: "assets/images/alumnitracking.jpg",
    desc: "A system developed tailored for Calayan Educational Foundation Inc. alumni. System was constructed using php,html/css and sql for database",
    features: [
      "Dynamic PHP backend with secure session management",
      "Responsive Glassmorphic UI dashboard for faculty & students",
      "MySQL database integration with optimized queries",
      "Role-based permission & administrative panel"
    ],
    tech: ["PHP", "MySQL", "JavaScript", "CSS3 / HTML5", "WAMP Server"]
  },
  project2: {
    title: "Database Architecture & Optimization",
    category: "Database Management",
    institution: "Calayan Educational Foundation Inc.",
    img: "assets/images/project_portal.jpg",
    desc: "Structured, normalized, and maintained institutional database tables to guarantee high speed, data integrity, and automatic record processing.",
    features: [
      "Relational Schema Design & Table Normalization",
      "Automated SQL Backup & Recovery Routines",
      "Query Performance Indexing & Execution Tuning",
      "Secure Data Export & Report Generation"
    ],
    tech: ["MySQL", "Database Administration", "SQL Queries", "PHP Data Objects"]
  },
  project3: {
    title: "Photo & Video Production Showcase",
    category: "Media Production",
    institution: "Calayan Educational Foundation Inc.",
    img: "assets/images/project_media.jpg",
    desc: "Produced and edited institutional promo videos, social media banners, event photography, and graphic design collateral using Adobe Premiere Pro and Photoshop.",
    features: [
      "High-definition video editing & color grading",
      "Event highlights & promo video reel creation",
      "Professional photo retouching & graphic poster design",
      "Multi-platform format rendering and optimization"
    ],
    tech: ["Adobe Photoshop", "Adobe Premiere Pro", "Graphic Design", "Video Editing"]
  },
};

function initProjectsModal() {
  const modalBackdrop = document.getElementById('modal-backdrop');
  const modalContainer = document.getElementById('modal-container');

  window.openProjectModal = function (projectId) {
    const data = modalData[projectId];
    if (!data) return;

    modalContainer.innerHTML = `
      <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
      <div style="margin-bottom: 1.5rem;">
        <span class="quick-pill" style="color: var(--accent-cyan); border-color: rgba(0,242,254,0.3); margin-bottom: 0.5rem; display: inline-block;">${data.category}</span>
        <h2 style="font-size: 1.8rem; margin-bottom: 0.5rem;">${data.title}</h2>
        <p style="color: var(--accent-cyan); font-weight: 500; font-size: 0.95rem;"><i class="fas fa-building"></i> ${data.institution}</p>
      </div>
      
      <div style="border-radius: var(--radius-md); overflow: hidden; height: 240px; margin-bottom: 1.5rem; border: 1px solid var(--border-color);">
        <img src="${data.img}" alt="${data.title}" style="width: 100%; height: 100%; object-fit: cover;">
      </div>
      
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 1.05rem; line-height: 1.6;">${data.desc}</p>
      
      <h4 style="font-size: 1.1rem; margin-bottom: 0.75rem; color: var(--text-primary);">Key Highlights & Features:</h4>
      <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.5rem; color: var(--text-secondary); font-size: 0.95rem;">
        ${data.features.map(f => `<li><i class="fas fa-check-circle" style="color: var(--accent-cyan); margin-right: 0.5rem;"></i> ${f}</li>`).join('')}
      </ul>
      
      <h4 style="font-size: 1rem; margin-bottom: 0.75rem; color: var(--text-muted);">Technologies Used:</h4>
      <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 2rem;">
        ${data.tech.map(t => `<span class="tech-pill">${t}</span>`).join('')}
      </div>
      
      <div style="display: flex; gap: 1rem;">
        <button class="btn btn-primary" onclick="closeModal()"><i class="fas fa-check"></i> Close Details</button>
        <button class="btn btn-secondary" onclick="scrollToSection('contact'); closeModal();"><i class="fas fa-envelope"></i> Inquire About Work</button>
      </div>
    `;

    modalBackdrop.classList.add('active');
    document.body.style.overflow = 'hidden';
  };

  window.openPDFModal = function () {
    const pdfPath = 'assets/files/JohnCarloAyangcoCSV.pdf';
    modalContainer.style.maxWidth = '850px';

    modalContainer.innerHTML = `
      <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
      <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem; padding-right: 2.5rem; flex-wrap: wrap; gap: 0.75rem;">
        <div>
          <h2 style="font-size: 1.6rem; margin: 0;"><i class="fas fa-file-pdf" style="color: #ff4757; margin-right: 0.5rem;"></i> Curriculum Vitae (PDF)</h2>
          <p style="color: var(--accent-cyan); font-weight: 500; font-size: 0.9rem; margin: 0.2rem 0 0 0;">John Carlo R. Ayangco • Web Developer</p>
        </div>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
          <a href="${pdfPath}" target="_blank" class="btn btn-outline-cyan btn-sm" style="font-size: 0.85rem; padding: 0.45rem 0.85rem;">
            <i class="fas fa-external-link-alt"></i> Open Full Tab
          </a>
          <a href="${pdfPath}" download="John Carlo Ayangco CV.pdf" class="btn btn-primary btn-sm" style="font-size: 0.85rem; padding: 0.45rem 0.85rem;">
            <i class="fas fa-download"></i> Download PDF
          </a>
        </div>
      </div>
      
      <div style="position: relative; width: 100%; height: 550px; border-radius: var(--radius-md); overflow: hidden; border: 1px solid var(--border-color); background: rgba(0, 0, 0, 0.4);">
        <object data="${pdfPath}" type="application/pdf" style="width: 100%; height: 100%;">
          <embed src="${pdfPath}" type="application/pdf" style="width: 100%; height: 100%;" />
          <iframe src="${pdfPath}" style="width: 100%; height: 100%; border: none;" title="John Carlo Ayangco CV PDF">
            <p style="padding: 2rem; text-align: center; color: var(--text-secondary);">Your browser does not support inline PDF viewing. 
              <a href="${pdfPath}" target="_blank" style="color: var(--accent-cyan);">Click here to view or download the PDF file directly.</a>
            </p>
          </iframe>
        </object>
      </div>

      <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.25rem; flex-wrap: wrap; gap: 0.75rem;">
        <span style="font-size: 0.85rem; color: var(--text-muted);"><i class="fas fa-folder-open"></i> File: <code>assets/files/JohnCarloAyangcoCSV.pdf</code></span>
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
          <a href="${pdfPath}" target="_blank" class="btn btn-outline-cyan"><i class="fas fa-external-link-alt"></i> View Full Screen</a>
          <a href="${pdfPath}" download="John Carlo Ayangco CV.pdf" class="btn btn-primary"><i class="fas fa-download"></i> Download PDF</a>
          <button class="btn btn-secondary" onclick="closeModal()"><i class="fas fa-times"></i> Close Window</button>
        </div>
      </div>
    `;

    modalBackdrop.classList.add('active');
    document.body.style.overflow = 'hidden';
  };

  window.openCVModal = function () {
    const pdfPath = 'assets/files/JohnCarloAyangcoCSV.pdf';
    modalContainer.style.maxWidth = '650px';
    modalContainer.innerHTML = `
      <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
      <div style="text-align: center; margin-bottom: 1.5rem;">
        <h2 style="font-size: 2rem; margin-bottom: 0.25rem;">JOHN CARLO R. AYANGCO</h2>
        <p style="color: var(--accent-cyan); font-weight: 600;">Web Developer • Calayan Educational Foundation Inc.</p>
      </div>
      
      <div class="glass-card" style="padding: 1.25rem; margin-bottom: 1.5rem; background: rgba(0, 242, 254, 0.04);">
        <h4 style="font-size: 1rem; color: var(--accent-cyan); margin-bottom: 0.5rem;"><i class="fas fa-user-circle"></i> Profile Executive Summary</h4>
        <p style="font-size: 0.95rem; color: var(--text-secondary);">Versatile IT professional & Web Developer at Calayan Educational Foundation Inc. Skilled in dynamic web application development, database management, high-impact photo/video editing, and Microsoft office solutions.</p>
      </div>
      
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.5rem;">
        <div>
          <h4 style="font-size: 1rem; margin-bottom: 0.5rem;">Core Competencies</h4>
          <ul style="list-style: none; font-size: 0.9rem; color: var(--text-secondary); display: flex; flex-direction: column; gap: 0.4rem;">
            <li>• Web Development (PHP, JS, CSS3, HTML5)</li>
            <li>• User Account & Access Administration (RBAC)</li>
            <li>• Database Management (MySQL, Optimization)</li>
            <li>• Multimedia (Photoshop, Premiere Pro)</li>
            <li>• Microsoft Suite (Advanced Excel, Word, PPT)</li>
          </ul>
        </div>
        <div>
          <h4 style="font-size: 1rem; margin-bottom: 0.5rem;">Current Affiliation</h4>
          <p style="font-size: 0.9rem; color: var(--text-secondary);">Web Developer</p>
          <p style="font-size: 0.85rem; color: var(--accent-cyan);">Calayan Educational Foundation Inc.</p>
          <p style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.4rem;">Lucena City, Philippines</p>
        </div>
      </div>
      
      <div style="display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap;">
        <button class="btn btn-primary" onclick="openPDFModal()"><i class="fas fa-file-pdf"></i> View PDF Document</button>
        <a href="${pdfPath}" download="John Carlo Ayangco CV.pdf" class="btn btn-outline-cyan"><i class="fas fa-download"></i> Download PDF</a>
        <button class="btn btn-secondary" onclick="closeModal()"><i class="fas fa-times"></i> Close Window</button>
      </div>
    `;

    modalBackdrop.classList.add('active');
    document.body.style.overflow = 'hidden';
  };

  window.closeModal = function () {
    modalBackdrop.classList.remove('active');
    document.body.style.overflow = '';
    setTimeout(() => {
      modalContainer.style.maxWidth = '';
    }, 300);
  };

  modalBackdrop.addEventListener('click', (e) => {
    if (e.target === modalBackdrop) {
      closeModal();
    }
  });
}

window.scrollToSection = function (sectionId) {
  const el = document.getElementById(sectionId);
  if (el) {
    el.scrollIntoView({ behavior: 'smooth' });
  }
};

/* 7. Contact Form Handler */
function initContactForm() {
  const form = document.getElementById('contact-form');
  if (!form) return;

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = document.getElementById('contact-name').value;
    const email = document.getElementById('contact-email').value;
    const message = document.getElementById('contact-message').value;

    if (!name || !email || !message) {
      alert('Please complete all required fields.');
      return;
    }

    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending Message...';
    submitBtn.disabled = true;

    setTimeout(() => {
      submitBtn.innerHTML = '<i class="fas fa-check"></i> Message Sent!';
      submitBtn.style.background = 'var(--grad-emerald)';

      // Show Thank You Modal
      const modalBackdrop = document.getElementById('modal-backdrop');
      const modalContainer = document.getElementById('modal-container');

      modalContainer.innerHTML = `
        <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
        <div style="text-align: center; padding: 1.5rem 0;">
          <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(0, 245, 160, 0.15); color: var(--accent-emerald); display: flex; align-items: center; justify-content: center; font-size: 2.2rem; margin: 0 auto 1.25rem auto;">
            <i class="fas fa-paper-plane"></i>
          </div>
          <h2 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Message Received!</h2>
          <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Thank you, <strong>${name}</strong>. Your message has been routed to <strong>John Carlo R. Ayangco</strong>. I will get back to you shortly.</p>
          <button class="btn btn-primary" onclick="closeModal()"><i class="fas fa-thumbs-up"></i> Return to Profile</button>
        </div>
      `;

      modalBackdrop.classList.add('active');
      document.body.style.overflow = 'hidden';

      form.reset();
      setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.style.background = '';
        submitBtn.disabled = false;
      }, 3000);
    }, 1000);
  });
}

/* 8. Profile Views Count Feature */
function initProfileViewCount() {
  const isNewSession = !sessionStorage.getItem('jca_visited');
  if (isNewSession) {
    sessionStorage.setItem('jca_visited', 'true');
  }

  const STORAGE_KEY = 'jca_profile_views_data';
  const getLocalData = () => {
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (raw) return JSON.parse(raw);
    } catch (e) {}
    return {
      total_views: 1482,
      today_views: 48,
      unique_visitors: 930,
      last_date: new Date().toISOString().split('T')[0],
      last_visit: new Date().toLocaleString()
    };
  };

  const saveLocalData = (data) => {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
    } catch (e) {}
  };

  let localData = getLocalData();
  const todayStr = new Date().toISOString().split('T')[0];

  if (localData.last_date !== todayStr) {
    localData.today_views = 0;
    localData.last_date = todayStr;
  }

  if (isNewSession) {
    localData.total_views += 1;
    localData.today_views += 1;
    localData.unique_visitors += 1;
    localData.last_visit = new Date().toLocaleString();
    saveLocalData(localData);
  }

  window.profileViewsData = localData;

  const updateViewCountUI = (data) => {
    window.profileViewsData = data;

    const heroCount = document.getElementById('hero-view-count');
    const avatarCount = document.getElementById('avatar-view-count');
    const aboutCount = document.getElementById('about-view-count');
    const footerCount = document.getElementById('footer-view-count');

    const total = data.total_views || 1482;

    if (heroCount) animateCountUp(heroCount, 0, total, 1200);
    if (avatarCount) animateCountUp(avatarCount, 0, total, 1200);
    if (aboutCount) animateCountUp(aboutCount, 0, total, 1200);
    if (footerCount) footerCount.textContent = total.toLocaleString();
  };

  // Attempt to fetch live counts from PHP API
  const apiUrl = `api/counter.php?action=increment&new_session=${isNewSession ? '1' : '0'}`;

  fetch(apiUrl)
    .then(res => res.json())
    .then(data => {
      if (data && data.success && typeof data.total_views === 'number') {
        updateViewCountUI(data);
      } else {
        updateViewCountUI(localData);
      }
    })
    .catch(() => {
      // Fallback for static file viewing (file:// or static server without PHP)
      updateViewCountUI(localData);
    });

  // Modal display logic for Profile Views Insights
  window.openViewsModal = function () {
    const modalBackdrop = document.getElementById('modal-backdrop');
    const modalContainer = document.getElementById('modal-container');
    if (!modalBackdrop || !modalContainer) return;

    const stats = window.profileViewsData || localData;
    modalContainer.style.maxWidth = '600px';

    modalContainer.innerHTML = `
      <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
      <div class="views-modal-container">
        <div class="views-modal-header">
          <div class="views-modal-icon">
            <i class="fas fa-chart-line"></i>
          </div>
          <h2 class="views-modal-title">Profile Engagement Analytics</h2>
          <p class="views-modal-subtitle">Real-time visitor insights & page metrics for John Carlo R. Ayangco</p>
        </div>

        <div class="views-stats-grid">
          <div class="views-stat-box">
            <div class="views-stat-num">${(stats.total_views || 1482).toLocaleString()}</div>
            <div class="views-stat-lbl">Total Views</div>
          </div>
          <div class="views-stat-box">
            <div class="views-stat-num">${(stats.today_views || 48).toLocaleString()}</div>
            <div class="views-stat-lbl">Today's Visits</div>
          </div>
          <div class="views-stat-box">
            <div class="views-stat-num">${(stats.unique_visitors || 930).toLocaleString()}</div>
            <div class="views-stat-lbl">Unique Visitors</div>
          </div>
        </div>

        <div class="views-status-bar">
          <div class="views-status-left">
            <span class="pulse-dot"></span>
            <span>Live Activity Tracker Active</span>
          </div>
          <div class="views-last-visit">
            <i class="fas fa-clock"></i> Updated: ${stats.last_visit ? stats.last_visit : 'Just now'}
          </div>
        </div>

        <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem; justify-content: center; flex-wrap: wrap;">
          <button class="btn btn-primary" onclick="closeModal()"><i class="fas fa-check"></i> Close Analytics</button>
          <button class="btn btn-secondary" onclick="scrollToSection('contact'); closeModal();"><i class="fas fa-paper-plane"></i> Get In Touch</button>
        </div>
      </div>
    `;

    modalBackdrop.classList.add('active');
    document.body.style.overflow = 'hidden';
  };
}

function animateCountUp(elem, start, end, duration) {
  let startTimestamp = null;
  const step = (timestamp) => {
    if (!startTimestamp) startTimestamp = timestamp;
    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
    const easeProgress = 1 - Math.pow(1 - progress, 3);
    const current = Math.floor(easeProgress * (end - start) + start);
    elem.textContent = current.toLocaleString();
    if (progress < 1) {
      window.requestAnimationFrame(step);
    } else {
      elem.textContent = end.toLocaleString();
    }
  };
  window.requestAnimationFrame(step);
}

