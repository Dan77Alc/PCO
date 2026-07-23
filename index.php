<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSO - Software Innovador y Profesional</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Three.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <span class="brand-logo">PSO</span>
                <span class="brand-text">Premium Software</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#productos">Productos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#caracteristicas">Características</a></li>
                    <li class="nav-item"><a class="nav-link" href="#testimonios">Testimonios</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <h1 class="hero-title">Innovación en <span class="text-gradient">Software</span> de Alto Rendimiento</h1>
                    <p class="hero-subtitle">PSO desarrolla soluciones software que transforman negocios y optimizan procesos con tecnología de vanguardia.</p>
                    <div class="hero-buttons">
                        <button class="btn btn-primary btn-lg me-3" onclick="mostrarDemo()">
                            <i class="fas fa-play me-2"></i>Ver Demo
                        </button>
                        <button class="btn btn-outline-light btn-lg" onclick="contactar()">
                            <i class="fas fa-arrow-right me-2"></i>Contactar
                        </button>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div id="canvas3d" class="hero-canvas"></div>
                </div>
            </div>
        </div>
        <div class="hero-scroll-indicator">
            <div class="scroll-arrow"></div>
        </div>
    </section>
<BR>
    <!-- Productos Section -->
    <section id="productos" class="section-products">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2>Nuestros Productos</h2>
                <p class="section-subtitle">Soluciones software diseñadas para el éxito empresarial</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="product-card" data-product="1">
                        <div class="product-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>PSO Analytics Pro</h3>
                        <p>Plataforma de análisis de datos en tiempo real con IA integrada para insights empresariales.</p>
                        <div class="product-features">
                            <span><i class="fas fa-check"></i> Análisis predictivo</span>
                            <span><i class="fas fa-check"></i> Dashboards interactivos</span>
                            <span><i class="fas fa-check"></i> Reportes automáticos</span>
                        </div>
                        <button class="btn btn-outline-primary mt-3" onclick="mostrarInfoProducto(1)">Más Información</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="product-card" data-product="2">
                        <div class="product-icon">
                            <i class="fas fa-cloud"></i>
                        </div>
                        <h3>PSO Cloud Suite</h3>
                        <p>Solución completa de gestión en la nube para empresas de todos los tamaños.</p>
                        <div class="product-features">
                            <span><i class="fas fa-check"></i> Escalabilidad automática</span>
                            <span><i class="fas fa-check"></i> Seguridad enterprise</span>
                            <span><i class="fas fa-check"></i> Backup automático</span>
                        </div>
                        <button class="btn btn-outline-primary mt-3" onclick="mostrarInfoProducto(2)">Más Información</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="product-card" data-product="3">
                        <div class="product-icon">
                            <i class="fas fa-robot"></i>
                        </div>
                        <h3>PSO AI Assistant</h3>
                        <p>Asistente inteligente que automatiza tareas y mejora la productividad del equipo.</p>
                        <div class="product-features">
                            <span><i class="fas fa-check"></i> Procesamiento NLP</span>
                            <span><i class="fas fa-check"></i> Integración multi-plataforma</span>
                            <span><i class="fas fa-check"></i> Aprendizaje continuo</span>
                        </div>
                        <button class="btn btn-outline-primary mt-3" onclick="mostrarInfoProducto(3)">Más Información</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <br>
    <!-- Características Section -->
    <section id="caracteristicas" class="section-features">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2>Características Destacadas</h2>
                <p class="section-subtitle">Tecnología de punta para resultados excepcionales</p>
            </div>
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="feature-item">
                        <div class="feature-number">01</div>
                        <div class="feature-content">
                            <h3>Arquitectura Modular</h3>
                            <p>Sistemas escalables que crecen con tu negocio, adaptándose a tus necesidades específicas.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-number">02</div>
                        <div class="feature-content">
                            <h3>Seguridad Avanzada</h3>
                            <p>Protección enterprise-grade con encriptación end-to-end y compliance internacional.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-number">03</div>
                        <div class="feature-content">
                            <h3>Inteligencia Artificial</h3>
                            <p>Algoritmos de machine learning que optimizan procesos y generan insights valiosos.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div id="featureVisualization" class="feature-visualization">
                        <!-- 3D Visualization will be inserted here -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonios Section -->
    <section id="testimonios" class="section-testimonials">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2>Lo que Dicen Nuestros Clientes</h2>
                <p class="section-subtitle">Empresas que confían en nuestras soluciones</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"PSO Analytics transformó nuestra forma de tomar decisiones. La implementación fue impecable."</p>
                        </div>
                        <div class="testimonial-author">
                            <h5>María González</h5>
                            <span>CEO, TechCorp</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"La escalabilidad de PSO Cloud nos permitió crecer 300% sin problemas de infraestructura."</p>
                        </div>
                        <div class="testimonial-author">
                            <h5>Carlos Rodríguez</h5>
                            <span>CTO, StartupX</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-content">
                            <p>"El AI Assistant aumentó nuestra productividad en un 45%. Una inversión que vale cada centavo."</p>
                        </div>
                        <div class="testimonial-author">
                            <h5>Ana Martínez</h5>
                            <span>Directora de Operaciones</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto Section -->
    <section id="contacto" class="section-contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="section-header text-center mb-5">
                        <h2>¿Listo para Transformar tu Negocio?</h2>
                        <p class="section-subtitle">Contáctanos y descubre cómo PSO puede impulsar tu empresa</p>
                    </div>
                    <form id="contactForm" class="contact-form">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Nombre completo" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" placeholder="Correo electrónico" required>
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Empresa">
                            </div>
                            <div class="col-12">
                                <select class="form-select" required>
                                    <option value="">Interés en producto...</option>
                                    <option value="analytics">PSO Analytics Pro</option>
                                    <option value="cloud">PSO Cloud Suite</option>
                                    <option value="ai">PSO AI Assistant</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <textarea class="form-control" rows="5" placeholder="Mensaje" required></textarea>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Enviar Mensaje
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="footer-brand">
                        <span class="brand-logo">PSO</span>
                        <span class="brand-text">Premium Software</span>
                    </div>
                    <p class="footer-text">Innovación y excelencia en desarrollo de software empresarial.</p>
                </div>
                <div class="col-lg-6 text-lg-end">
                    <div class="social-links">
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-github"></i></a>
                    </div>
                    <p class="footer-copy">&copy; 2024 PSO. Todos los derechos reservados.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="js/main.js"></script>
</body>
</html>