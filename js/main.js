// Inicialización de Three.js para gráficos 3D más modernos
let scene, camera, renderer, particles, particleSystem;
let clock = new THREE.Clock();

function init3D() {
    // Scene
    scene = new THREE.Scene();
    scene.background = null;
    
    // Camera
    const canvas = document.getElementById('canvas3d');
    camera = new THREE.PerspectiveCamera(75, canvas.offsetWidth / canvas.offsetHeight, 0.1, 1000);
    camera.position.z = 15;
    
    // Renderer
    renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
    renderer.setSize(canvas.offsetWidth, canvas.offsetHeight);
    renderer.setClearColor(0x000000, 0);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    canvas.appendChild(renderer.domElement);
    
    // Crear un sistema de partículas más elaborado
    createParticleSystem();
    
    // Crear estructura geométrica central
    createCentralStructure();
    
    // Lights con colores neón
    const ambientLight = new THREE.AmbientLight(0x8B5FEB, 0.3);
    scene.add(ambientLight);
    
    const directionalLight1 = new THREE.DirectionalLight(0x9D4EDD, 1);
    directionalLight1.position.set(10, 10, 5);
    scene.add(directionalLight1);
    
    const directionalLight2 = new THREE.DirectionalLight(0x6A0DAD, 0.8);
    directionalLight2.position.set(-10, -10, 5);
    scene.add(directionalLight2);
    
    // Point lights neón
    const pointLight1 = new THREE.PointLight(0xC77DFF, 0.5, 100);
    pointLight1.position.set(5, 5, 5);
    scene.add(pointLight1);
    
    const pointLight2 = new THREE.PointLight(0x5A189A, 0.5, 100);
    pointLight2.position.set(-5, -5, 5);
    scene.add(pointLight2);
    
    // Animation
    animate();
    
    // Handle resize
    window.addEventListener('resize', onWindowResize);
}

function createParticleSystem() {
    const particlesGeometry = new THREE.BufferGeometry();
    const count = 2000;
    
    const positions = new Float32Array(count * 3);
    const colors = new Float32Array(count * 3);
    const sizes = new Float32Array(count);
    
    for (let i = 0; i < count * 3; i += 3) {
        // Posiciones en una esfera
        const radius = 8 + Math.random() * 4;
        const theta = Math.random() * Math.PI * 2;
        const phi = Math.random() * Math.PI;
        
        positions[i] = radius * Math.sin(phi) * Math.cos(theta);
        positions[i + 1] = radius * Math.sin(phi) * Math.sin(theta);
        positions[i + 2] = radius * Math.cos(phi);
        
        // Colores neón morados
        const colorVariation = Math.random() * 0.3;
        colors[i] = 0.6 + colorVariation; // R
        colors[i + 1] = 0.2 + colorVariation * 0.5; // G
        colors[i + 2] = 0.9 + colorVariation; // B
        
        sizes[i / 3] = Math.random() * 0.1 + 0.05;
    }
    
    particlesGeometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    particlesGeometry.setAttribute('color', new THREE.BufferAttribute(colors, 3));
    particlesGeometry.setAttribute('size', new THREE.BufferAttribute(sizes, 1));
    
    const particlesMaterial = new THREE.PointsMaterial({
        size: 0.1,
        vertexColors: true,
        transparent: true,
        opacity: 0.8,
        blending: THREE.AdditiveBlending,
        sizeAttenuation: true
    });
    
    particleSystem = new THREE.Points(particlesGeometry, particlesMaterial);
    scene.add(particleSystem);
}

function createCentralStructure() {
    // Crear una estructura geométrica compleja y moderna
    const group = new THREE.Group();
    
    // Torus knot principal
    const torusKnotGeometry = new THREE.TorusKnotGeometry(3, 1, 200, 32);
    const torusKnotMaterial = new THREE.MeshPhongMaterial({
        color: 0x9D4EDD,
        emissive: 0x5A189A,
        emissiveIntensity: 0.5,
        shininess: 100,
        transparent: true,
        opacity: 0.8,
        wireframe: false
    });
    
    const torusKnot = new THREE.Mesh(torusKnotGeometry, torusKnotMaterial);
    group.add(torusKnot);
    
    // Esferas flotantes alrededor
    const sphereGeometry = new THREE.SphereGeometry(0.3, 16, 16);
    const sphereMaterial = new THREE.MeshBasicMaterial({
        color: 0xC77DFF,
        transparent: true,
        opacity: 0.7
    });
    
    for (let i = 0; i < 8; i++) {
        const angle = (i / 8) * Math.PI * 2;
        const radius = 4;
        
        const sphere = new THREE.Mesh(sphereGeometry, sphereMaterial);
        sphere.position.x = Math.cos(angle) * radius;
        sphere.position.y = Math.sin(angle) * radius;
        sphere.position.z = Math.sin(angle * 2) * 1.5;
        
        group.add(sphere);
    }
    
    // Anillos circulares
    const ringGeometry = new THREE.TorusGeometry(5, 0.1, 16, 100);
    const ringMaterial = new THREE.MeshBasicMaterial({
        color: 0xE0AAFF,
        transparent: true,
        opacity: 0.4,
        side: THREE.DoubleSide
    });
    
    const ring1 = new THREE.Mesh(ringGeometry, ringMaterial);
    ring1.rotation.x = Math.PI / 2;
    group.add(ring1);
    
    const ring2 = new THREE.Mesh(ringGeometry, ringMaterial);
    ring2.rotation.y = Math.PI / 2;
    group.add(ring2);
    
    scene.add(group);
    
    // Guardar referencia para animación
    scene.userData.centralStructure = group;
    scene.userData.torusKnot = torusKnot;
    scene.userData.ring1 = ring1;
    scene.userData.ring2 = ring2;
}

function animate() {
    requestAnimationFrame(animate);
    
    const elapsedTime = clock.getElapsedTime();
    
    // Rotar el sistema de partículas
    if (particleSystem) {
        particleSystem.rotation.y = elapsedTime * 0.1;
        particleSystem.rotation.x = Math.sin(elapsedTime * 0.05) * 0.1;
    }
    
    // Animar la estructura central
    if (scene.userData.centralStructure) {
        const structure = scene.userData.centralStructure;
        structure.rotation.x = elapsedTime * 0.2;
        structure.rotation.y = elapsedTime * 0.3;
        structure.rotation.z = Math.sin(elapsedTime * 0.1) * 0.1;
    }
    
    if (scene.userData.torusKnot) {
        scene.userData.torusKnot.rotation.z = elapsedTime * 0.5;
    }
    
    if (scene.userData.ring1) {
        scene.userData.ring1.rotation.z = elapsedTime * 0.2;
    }
    
    if (scene.userData.ring2) {
        scene.userData.ring2.rotation.x = elapsedTime * 0.15;
    }
    
    // Efecto de pulsación para las luces
    const pulse = Math.sin(elapsedTime * 2) * 0.5 + 0.5;
    scene.traverse((child) => {
        if (child.isPointLight) {
            child.intensity = 0.3 + pulse * 0.4;
        }
    });
    
    renderer.render(scene, camera);
}

function onWindowResize() {
    const canvas = document.getElementById('canvas3d');
    camera.aspect = canvas.offsetWidth / canvas.offsetHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(canvas.offsetWidth, canvas.offsetHeight);
}

// SweetAlert Functions (mantener igual)
function mostrarDemo() {
    Swal.fire({
        title: 'Demo Interactivo',
        html: `
            <div class="text-center">
                <i class="fas fa-play-circle text-primary" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                <p>¿Te gustaría programar una demostración personalizada con uno de nuestros especialistas?</p>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Programar Demo',
        cancelButtonText: 'Más tarde',
        confirmButtonColor: '#6366f1',
        customClass: {
            popup: 'rounded-3xl'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('contacto').scrollIntoView({ behavior: 'smooth' });
        }
    });
}

function contactar() {
    Swal.fire({
        title: '¡Hablemos!',
        html: `
            <div class="text-left">
                <p class="mb-3">Estamos aquí para ayudarte. Elige cómo prefieres contactarnos:</p>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" onclick="scrollToContact()">
                        <i class="fas fa-envelope me-2"></i>Formulario de Contacto
                    </button>
                    <button class="btn btn-outline-primary" onclick="Swal.close()">
                        <i class="fas fa-phone me-2"></i>Llamar: +1 (555) 123-4567
                    </button>
                </div>
            </div>
        `,
        showConfirmButton: false,
        showCloseButton: true
    });
}

function scrollToContact() {
    document.getElementById('contacto').scrollIntoView({ behavior: 'smooth' });
    Swal.close();
}

function mostrarInfoProducto(productId) {
    const products = {
        1: {
            title: 'PSO Analytics Pro',
            description: 'Plataforma completa de análisis de datos con machine learning integrado.',
            features: ['Análisis predictivo', 'Dashboards interactivos', 'Reportes automáticos', 'Integración API', 'Soporte 24/7'],
            price: 'Desde $499/mes'
        },
        2: {
            title: 'PSO Cloud Suite',
            description: 'Solución de gestión en la nube con máxima seguridad y escalabilidad.',
            features: ['Escalabilidad automática', 'Seguridad enterprise', 'Backup automático', 'Monitorización 24/7', 'SLA 99.9%'],
            price: 'Desde $299/mes'
        },
        3: {
            title: 'PSO AI Assistant',
            description: 'Asistente inteligente que revoluciona la productividad empresarial.',
            features: ['Procesamiento NLP', 'Integración multi-plataforma', 'Aprendizaje continuo', 'Soporte multi-idioma', 'Customización'],
            price: 'Desde $199/mes'
        }
    };
    
    const product = products[productId];
    
    Swal.fire({
        title: product.title,
        html: `
            <div class="text-left">
                <p class="mb-3">${product.description}</p>
                <h6 class="fw-bold mb-2">Características principales:</h6>
                <ul class="list-unstyled">
                    ${product.features.map(feature => `<li class="mb-1"><i class="fas fa-check text-success me-2"></i>${feature}</li>`).join('')}
                </ul>
                <div class="mt-4 p-3 bg-light rounded">
                    <h5 class="text-primary mb-0">${product.price}</h5>
                </div>
            </div>
        `,
        confirmButtonText: 'Solicitar Cotización',
        confirmButtonColor: '#6366f1',
        showCancelButton: true,
        cancelButtonText: 'Cerrar',
        width: '600px'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('contacto').scrollIntoView({ behavior: 'smooth' });
        }
    });
}

// Smooth Scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Navbar Scroll Effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Form Submission
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    Swal.fire({
        title: '¡Mensaje Enviado!',
        text: 'Te contactaremos dentro de las próximas 24 horas.',
        icon: 'success',
        confirmButtonColor: '#6366f1'
    }).then(() => {
        this.reset();
    });
});

// Particle Effect para el fondo
function createParticles() {
    const heroSection = document.querySelector('.hero-section');
    for (let i = 0; i < 50; i++) {
        const particle = document.createElement('div');
        particle.classList.add('particle');
        particle.style.width = Math.random() * 5 + 2 + 'px';
        particle.style.height = particle.style.width;
        particle.style.left = Math.random() * 100 + '%';
        particle.style.top = Math.random() * 100 + '%';
        particle.style.animationDelay = Math.random() * 20 + 's';
        particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
        particle.style.background = `rgba(${157 + Math.random() * 50}, ${78 + Math.random() * 50}, ${221 + Math.random() * 34}, ${0.3 + Math.random() * 0.4})`;
        heroSection.appendChild(particle);
    }
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    init3D();
    createParticles();
    
    // Add hover effects to product cards
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
});

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe elements for animation
document.addEventListener('DOMContentLoaded', function() {
    const animateElements = document.querySelectorAll('.product-card, .feature-item, .testimonial-card');
    animateElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});