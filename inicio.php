<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PCO Solutions - Conecta. Visualiza. Optimiza.</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Particles.js -->
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body, html {
            height: 100%;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        #particles-js {
            position: fixed;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0a1428 0%, #151f3d 25%, #2d1a5c 75%, #1a0d3a 100%);
            z-index: -1;
        }

        .navbar {
            background: linear-gradient(90deg, rgba(5, 10, 20, 0.95) 0%, rgba(41, 98, 255, 0.15) 50%, rgba(124, 77, 255, 0.15) 100%) !important;
            backdrop-filter: blur(15px);
            padding: 12px 0;
            transition: all 0.4s ease;
            border-bottom: 1px solid rgba(41, 98, 255, 0.3);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            color: white !important;
            letter-spacing: 1.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-text {
            background: linear-gradient(45deg, #ffffff, #bbdefb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 900;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 600;
            margin: 0 8px;
            transition: all 0.3s ease;
            position: relative;
            padding: 8px 15px !important;
            border-radius: 25px;
        }

        .navbar-nav .nav-link:hover {
            color: white !important;
            background: rgba(41, 98, 255, 0.15);
            transform: translateY(-2px);
        }

        .navbar-nav .nav-link.active {
            background: linear-gradient(45deg, #2962ff, #7c4dff);
            color: white !important;
        }

        .container-main {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            padding: 120px 20px 20px;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 50px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .pco-text {
            font-size: 7em;
            font-weight: 900;
            background: linear-gradient(45deg, #2962ff, #7c4dff, #2962ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: textGlow 2s ease-in-out infinite alternate;
            text-shadow: 3px 3px 15px rgba(41, 98, 255, 0.3);
        }

        .logo-text {
            text-align: left;
        }

        .logo h1 {
            font-size: 150px;
           
            letter-spacing: 3px;
            margin-bottom: 10px;
            text-transform: uppercase;
            text-shadow: 3px 3px 15px rgba(0, 0, 0, 0.5);
            background: linear-gradient(45deg, #ffffff, #bbdefb, #e3f2fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .tagline {
            font-size: 2rem;
            font-weight: 300;
            margin-bottom: 60px;
            letter-spacing: 2px;
            color: #bbdefb;
            position: relative;
            display: inline-block;
        }

        .tagline::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, #2962ff, #7c4dff);
            border-radius: 2px;
        }

        .opc-ua {
            max-width: 900px;
            margin-bottom: 70px;
            position: relative;
        }

        .opc-ua h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 25px;
            line-height: 1.4;
            color: #e8eaf6;
            text-shadow: 1px 1px 8px rgba(0, 0, 0, 0.4);
            position: relative;
            display: inline-block;
        }

        .opc-ua h2::before {
            content: '';
            position: absolute;
            left: -20px;
            top: 50%;
            transform: translateY(-50%);
            width: 10px;
            height: 80%;
            background: linear-gradient(180deg, #2962ff, #7c4dff);
            border-radius: 5px;
        }

        .buttons {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn {
            padding: 18px 45px;
            font-size: 1.2rem;
            font-weight: 700;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.4s ease;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(45deg, #1565c0, #2979ff, #1565c0);
            background-size: 200% 200%;
            color: white;
            box-shadow: 0 8px 25px rgba(41, 121, 255, 0.5);
            animation: gradientShift 3s ease infinite;
        }

        .btn-primary:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 12px 30px rgba(41, 121, 255, 0.7);
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 3px solid rgba(255, 255, 255, 0.7);
            position: relative;
            overflow: hidden;
        }

        .btn-secondary::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, #2962ff, #7c4dff);
            z-index: -1;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.4s ease;
        }

        .btn-secondary:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .btn-secondary:hover {
            border-color: transparent;
            transform: translateY(-5px);
        }

        /* Secciones adicionales */
        .section {
            padding: 100px 20px;
            position: relative;
            z-index: 1;
        }

        .section-light {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        }

        .section-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 60px;
            text-align: center;
            color: white;
            text-transform: uppercase;
            letter-spacing: 2px;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 150px;
            height: 4px;
            background: linear-gradient(90deg, #2962ff, #7c4dff);
            border-radius: 2px;
        }

        .card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 40px 30px;
            color: white;
            transition: all 0.4s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #2962ff, #7c4dff);
        }

        .card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.4);
        }

        .card-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #2962ff, #7c4dff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: #bbdefb;
        }

        .card-text {
            color: #e3f2fd;
            line-height: 1.7;
            font-size: 1.1rem;
        }

        /* Animaciones personalizadas */
        @keyframes textGlow {
            0% { text-shadow: 3px 3px 15px rgba(41, 98, 255, 0.5); }
            100% { text-shadow: 3px 3px 25px rgba(124, 77, 255, 0.8); }
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Partículas personalizadas */
        .particle-side {
            position: absolute;
            top: 0;
            width: 50%;
            height: 100%;
        }

        #particles-left {
            left: 0;
        }

        #particles-right {
            right: 0;
        }

        @media (max-width: 768px) {
            .logo h1 {
                font-size: 2.8rem;
            }
            
            .pco-text {
                font-size: 3.5rem;
            }
            
            .tagline {
                font-size: 1.6rem;
            }
            
            .opc-ua h2 {
                font-size: 2rem;
            }
            
            .btn {
                padding: 15px 35px;
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2.5rem;
            }
            
            .logo-section {
                flex-direction: column;
                text-align: center;
            }
            
            .logo-text {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <!-- Barra de navegación Bootstrap -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#inicio">
                <span class="brand-text">PCO SOLUTIONS</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#servicios">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#soluciones">Soluciones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#nosotros">Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contacto">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenedores de partículas divididas -->
    <div id="particles-js">
        <div id="particles-left" class="particle-side"></div>
        <div id="particles-right" class="particle-side"></div>
    </div>
    
    <!-- Contenido principal -->
    <div class="container-main" id="inicio">
        <div class="logo-section">
            <!-- <div class="pco-text animate__animated animate__fadeInLeft">
                PCO
            </div> -->
            <div class="logo-text">
                <h1 class="animate__animated animate__fadeInDown">CONECTA. VISUALIZA. OPTIMIZA.</h1>
                <div class="tagline animate__animated animate__fadeInUp">PCO Solutions</div>
            </div>
        </div>
        
        <div class="opc-ua animate__animated animate__fadeInUp">
            <h2>PCO: La columna vertebral de tu industria inteligente.</h2>
        </div>
        
        <div class="buttons">
            <button class="btn btn-primary animate__animated animate__pulse animate__infinite animate__slower">SOLICITAR DEMO GRATUITA</button>
            <button class="btn btn-secondary">Más información</button>
        </div>
    </div>

    <!-- Sección de servicios -->
    <section class="section section-light" id="servicios">
        <div class="container">
            <h2 class="section-title">Nuestros Servicios</h2>
            <div class="row g-5">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-icon">
                            <i class="fas fa-network-wired"></i>
                        </div>
                        <h3 class="card-title">Implementación PCO</h3>
                        <p class="card-text">Desarrollamos e implementamos soluciones PCO personalizadas para conectar tus sistemas industriales y optimizar procesos de manera eficiente.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="card-title">Monitoreo en Tiempo Real</h3>
                        <p class="card-text">Sistemas avanzados de visualización que te permiten monitorear en tiempo real el estado de tus equipos y procesos industriales.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-icon">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h3 class="card-title">Optimización de Procesos</h3>
                        <p class="card-text">Analizamos datos de producción para identificar oportunidades de mejore y aumentar significativamente la eficiencia operativa.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Configuración para partículas azules (lado izquierdo) - MÁS GRANDES
        particlesJS("particles-left", {
            "particles": {
                "number": {
                    "value": 20, // Menos partículas pero más grandes
                    "density": {
                        "enable": true,
                        "value_area": 300
                    }
                },
                "color": {
                    "value": "#2962ff" // Azul
                },
                "shape": {
                    "type": "circle",
                    "stroke": {
                        "width": 0,
                        "color": "#000000"
                    }
                },
                "opacity": {
                    "value": 0.9,
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 1,
                        "opacity_min": 0.5,
                        "sync": false
                    }
                },
                "size": {
                    "value": 8, // Partículas más grandes
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 2,
                        "size_min": 4, // Tamaño mínimo más grande
                        "sync": false
                    }
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#2962ff", // Líneas azules
                    "opacity": 0.6,
                    "width": 2 // Líneas más gruesas
                },
                "move": {
                    "enable": true,
                    "speed": 1.2,
                    "direction": "none",
                    "random": true,
                    "straight": false,
                    "out_mode": "bounce",
                    "bounce": false
                }
            },
            "interactivity": {
                "detect_on": "canvas",
                "events": {
                    "onhover": {
                        "enable": true,
                        "mode": "grab"
                    },
                    "onclick": {
                        "enable": true,
                        "mode": "push"
                    }
                },
                "modes": {
                    "grab": {
                        "distance": 160,
                        "line_linked": {
                            "opacity": 0.9
                        }
                    },
                    "push": {
                        "particles_nb": 2
                    }
                }
            }
        });

        // Configuración para partículas moradas (lado derecho) - MÁS GRANDES
        particlesJS("particles-right", {
            "particles": {
                "number": {
                    "value": 20, // Menos partículas pero más grandes
                    "density": {
                        "enable": true,
                        "value_area": 300
                    }
                },
                "color": {
                    "value": "#7c4dff" // Morado
                },
                "shape": {
                    "type": "circle",
                    "stroke": {
                        "width": 0,
                        "color": "#000000"
                    }
                },
                "opacity": {
                    "value": 0.9,
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 1,
                        "opacity_min": 0.5,
                        "sync": false
                    }
                },
                "size": {
                    "value": 8, // Partículas más grandes
                    "random": true,
                    "anim": {
                        "enable": true,
                        "speed": 2,
                        "size_min": 4, // Tamaño mínimo más grande
                        "sync": false
                    }
                },
                "line_linked": {
                    "enable": true,
                    "distance": 150,
                    "color": "#7c4dff", // Líneas moradas
                    "opacity": 0.6,
                    "width": 2 // Líneas más gruesas
                },
                "move": {
                    "enable": true,
                    "speed": 1.2,
                    "direction": "none",
                    "random": true,
                    "straight": false,
                    "out_mode": "bounce",
                    "bounce": false
                }
            },
            "interactivity": {
                "detect_on": "canvas",
                "events": {
                    "onhover": {
                        "enable": true,
                        "mode": "grab"
                    },
                    "onclick": {
                        "enable": true,
                        "mode": "push"
                    }
                },
                "modes": {
                    "grab": {
                        "distance": 160,
                        "line_linked": {
                            "opacity": 0.9
                        }
                    },
                    "push": {
                        "particles_nb": 2
                    }
                }
            }
        });

        // Efecto de cambio de navbar al hacer scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'linear-gradient(90deg, rgba(5, 10, 20, 0.98) 0%, rgba(41, 98, 255, 0.2) 50%, rgba(124, 77, 255, 0.2) 100%)';
                navbar.style.padding = '8px 0';
            } else {
                navbar.style.background = 'linear-gradient(90deg, rgba(5, 10, 20, 0.95) 0%, rgba(41, 98, 255, 0.15) 50%, rgba(124, 77, 255, 0.15) 100%)';
                navbar.style.padding = '12px 0';
            }
        });

        // Animación para los enlaces de navegación
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remover clase active de todos los enlaces
                document.querySelectorAll('.nav-link').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Agregar clase active al enlace clickeado
                this.classList.add('active');
                
                const targetId = this.getAttribute('href');
                const targetSection = document.querySelector(targetId);
                
                window.scrollTo({
                    top: targetSection.offsetTop - 80,
                    behavior: 'smooth'
                });
            });
        });

        // Efecto de aparición para las tarjetas
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    entry.target.style.animation = 'fadeInUp 0.6s ease-out';
                }
            });
        }, observerOptions);

        // Aplicar efecto a las tarjetas
        document.querySelectorAll('.card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            observer.observe(card);
        });

        // Efecto de escritura para el título
        const title = document.querySelector('.logo h1');
        const text = title.textContent;
        title.textContent = '';
        
        let i = 0;
        const typeWriter = () => {
            if (i < text.length) {
                title.textContent += text.charAt(i);
                i++;
                setTimeout(typeWriter, 100);
            }
        };
        
        // Iniciar efecto de escritura después de cargar la página
        window.addEventListener('load', () => {
            setTimeout(typeWriter, 1000);
        });
    </script>
</body>
</html>