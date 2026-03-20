// Typed.js
function initTyping() {
    if (document.querySelector('.typed-text') && typeof Typed !== 'undefined') {
        new Typed('.typed-text', {
            strings: ['UI Creator', 'Problem Solver', 'Web Developer'],
            typeSpeed: 60,
            backSpeed: 40,
            backDelay: 1500,
            loop: true,
            cursorChar: '|'
        });
    }
}

// Navbar shrink, background & scrollSpy
function initNavbar() {
    const navbar = document.getElementById('navbar');
    const sections = document.querySelectorAll('section');
    const navItems = document.querySelectorAll('.nav-links .nav-item');

    window.addEventListener('scroll', () => {
        // Sticky shrink
        if (navbar && window.scrollY > 50) navbar.classList.add('scrolled');
        else if (navbar) navbar.classList.remove('scrolled');

        // ScrollSpy
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            if (pageYOffset >= sectionTop - 200) {
                current = section.getAttribute('id');
            }
        });

        navItems.forEach(item => {
            item.classList.remove('active');
            if (item.getAttribute('href') && item.getAttribute('href').includes('#' + current) && current !== '') {
                item.classList.add('active');
            }
        });
        
        // Fallback for extreme top
        if (pageYOffset < 100 && navItems.length > 0) {
            navItems.forEach(i => i.classList.remove('active'));
            navItems[0].classList.add('active');
        }
    });
}

// Three.js Interactive Mesh Orb
function initAvatar() {
  const container = document.getElementById('canvas-container');
  if (!container || typeof THREE === 'undefined') return;

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(50, container.clientWidth / container.clientHeight, 0.1, 1000);
  const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
  renderer.setPixelRatio(window.devicePixelRatio);
  renderer.setSize(container.clientWidth, container.clientHeight);
  container.appendChild(renderer.domElement);

  const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
  scene.add(ambientLight);
  
  const dLight1 = new THREE.DirectionalLight(0x06b6d4, 4); // Cyan
  dLight1.position.set(2, 2, 2);
  scene.add(dLight1);

  const dLight2 = new THREE.DirectionalLight(0x8b5cf6, 4); // Purple
  dLight2.position.set(-2, -2, 2);
  scene.add(dLight2);

  // Low detail Icosahedron for performance
  const geometry = new THREE.IcosahedronGeometry(2.8, 1); 

  const material = new THREE.MeshStandardMaterial({ 
    color: 0x020617,
    roughness: 0.2,
    metalness: 0.8,
    wireframe: true,
    emissive: 0x8b5cf6,
    emissiveIntensity: 0.5
  });
  
  const mesh = new THREE.Mesh(geometry, material);
  scene.add(mesh);

  camera.position.z = 7;

  let targetX = 0; let targetY = 0;
  
  document.addEventListener('mousemove', (e) => {
    targetY = (e.clientX / window.innerWidth) * 2 - 1;
    targetX = -(e.clientY / window.innerHeight) * 2 + 1;
  });

  function animate() {
    requestAnimationFrame(animate);
    const time = Date.now() * 0.001;
    
    // Smooth performance global scale breathing effect instead of vertex manip
    const scale = 1 + Math.sin(time * 2) * 0.05;
    mesh.scale.setScalar(scale);

    // Smooth follow mouse
    mesh.rotation.x += 0.03 * (targetX - mesh.rotation.x);
    mesh.rotation.y += 0.03 * (targetY - mesh.rotation.y);

    renderer.render(scene, camera);
  }
  animate();

  window.addEventListener('resize', () => {
    if(container) {
      camera.aspect = container.clientWidth / container.clientHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(container.clientWidth, container.clientHeight);
    }
  });
}

// Custom cursor removed by request.

// GSAP Animations (Minimalized)
function initAnimations() {
  if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') return;
  gsap.registerPlugin(ScrollTrigger);

  // Hero only (very fast, fully visible)
  gsap.from(".hero-content > *", { y: 20, opacity: 0, duration: 0.6, stagger: 0.1, ease: "power2.out" });
  
  // Progress bars
  ScrollTrigger.create({
    trigger: ".skills",
    start: "top 90%",
    onEnter: () => {
      gsap.to(".progress", { scaleX: 1, duration: 1, stagger: 0.1, ease: "power2.out" });
    }
  });
}

// Modal Logic
function initProjectModal() {
    const modal = document.getElementById('project-modal');
    if(!modal) return;
    
    const closeBtn = document.getElementById('modal-close');
    const title = document.getElementById('modal-title');
    const desc = document.getElementById('modal-desc');
    const img = document.getElementById('modal-img');
    const techSpan = document.getElementById('modal-tech');
    const demoBtn = document.getElementById('modal-demo');
    const codeBtn = document.getElementById('modal-code');

    document.querySelectorAll('.view-details-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const index = btn.getAttribute('data-index');
            if(typeof allProjectsData !== 'undefined' && allProjectsData[index]) {
                const proj = allProjectsData[index];
                title.textContent = proj.title;
                desc.innerHTML = proj.description.replace(/\n/g, '<br>');
                img.src = proj.display_image;
                
                techSpan.innerHTML = '';
                proj.tech_stack.split(',').forEach(t => {
                    const span = document.createElement('span');
                    span.className = 'badge neon-border';
                    span.textContent = t.trim();
                    techSpan.appendChild(span);
                });

                if(proj.demo_link) { demoBtn.style.display = 'inline-flex'; demoBtn.href = proj.demo_link; }
                else { demoBtn.style.display = 'none'; }
                
                if(proj.source_link) { codeBtn.style.display = 'inline-flex'; codeBtn.href = proj.source_link; }
                else { codeBtn.style.display = 'none'; }

                modal.classList.add('active');
            }
        });
    });

    closeBtn.addEventListener('click', () => modal.classList.remove('active'));
    modal.addEventListener('click', (e) => {
        if(e.target === modal) modal.classList.remove('active');
    });
}

document.addEventListener("DOMContentLoaded", () => {
  initTyping();
  initNavbar();
  initAvatar();
  initAnimations();
  initProjectModal();

  // Removed VanillaTilt for a more minimal experience
  
  // Floating Placeholder Logic for form to allow CSS :placeholder-shown to work
  document.querySelectorAll('input.form-control, textarea.form-control').forEach(el => {
      el.setAttribute('placeholder', ' ');
  });
});
