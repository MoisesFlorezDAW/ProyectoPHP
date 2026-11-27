<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CYBEX</title>

    <link rel="stylesheet" href="./assets/css/style.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

    <header>
        <div class="logo">
            <i class="fa-solid fa-shield-halved"></i>
            CYBEX
        </div>

        <nav>
            <a href="#inicio">Inicio</a>
            <a href="#servicios">Servicios</a>
            <a href="#dashboard">Dashboard</a>
            <a href="#informes">Informes</a>
            <a href="#contacto">Contacto</a>
        </nav>

        <a class="btn-login" href="login.php">
            Iniciar sesión
        </a>
    </header>

    <section id="inicio" class="hero">

        <div class="hero-content">
            <span class="badge">
                Plataforma Profesional de Ciberseguridad
            </span>

            <h1>
                Evaluamos y fortalecemos la seguridad de tu empresa
            </h1>

            <p>
                Detectamos vulnerabilidades, analizamos riesgos,
                generamos informes detallados y proponemos planes de
                mitigación adaptados a las necesidades de cada organización.
            </p>

            <div class="hero-buttons">
                <a href="vista/login.php" class="btn-primary">
                    Solicitar Auditoría
                </a>

                <a href="vista/servicios.php" class="btn-secondary">
                    Ver Servicios
                </a>
            </div>
        </div>

        <div class="hero-image">
            <i class="fa-solid fa-user-shield"></i>
        </div>

    </section>

    <section class="stats">

        <div class="stat-card">
            <h2>250+</h2>
            <p>Empresas auditadas</p>
        </div>

        <div class="stat-card">
            <h2>12000+</h2>
            <p>Vulnerabilidades detectadas</p>
        </div>

        <div class="stat-card">
            <h2>95%</h2>
            <p>Incidentes prevenidos</p>
        </div>

        <div class="stat-card">
            <h2>24/7</h2>
            <p>Monitorización continua</p>
        </div>

    </section>

    <section id="servicios" class="services">

        <h2>Nuestros Servicios</h2>

        <div class="services-container">

            <article class="service-card">
                <i class="fa-solid fa-bug"></i>

                <h3>Detección de Vulnerabilidades</h3>

                <p>
                    Identificación de fallos de seguridad en
                    sistemas, redes y aplicaciones.
                </p>
            </article>

            <article class="service-card">
                <i class="fa-solid fa-file-shield"></i>

                <h3>Informes de Riesgo</h3>

                <p>
                    Documentación completa de amenazas,
                    impacto y recomendaciones.
                </p>
            </article>

            <article class="service-card">
                <i class="fa-solid fa-shield-virus"></i>

                <h3>Planes de Mitigación</h3>

                <p>
                    Estrategias de corrección adaptadas
                    a cada empresa.
                </p>
            </article>

            <article class="service-card">
                <i class="fa-solid fa-chart-line"></i>

                <h3>Seguimiento de Seguridad</h3>

                <p>
                    Evolución del nivel de protección
                    y cumplimiento de objetivos.
                </p>
            </article>

        </div>

    </section>

    <section id="dashboard" class="dashboard">

        <h2>Panel de Seguridad</h2>

        <div class="dashboard-grid">

            <div class="dashboard-card critical">
                <h3>Críticas</h3>
                <p>5</p>
            </div>

            <div class="dashboard-card medium">
                <h3>Medias</h3>
                <p>14</p>
            </div>

            <div class="dashboard-card solved">
                <h3>Resueltas</h3>
                <p>126</p>
            </div>

            <div class="dashboard-card score">
                <h3>Índice de Seguridad</h3>
                <p>84/100</p>
            </div>

        </div>

    </section>

    <section id="informes" class="reports">

        <h2>Últimos Informes</h2>

        <div class="report-card">
            <h3>Auditoría Web Corporativa</h3>

            <p>
                Estado: Completado
            </p>

            <button>
                Descargar PDF
            </button>
        </div>

        <div class="report-card">
            <h3>Revisión de Infraestructura</h3>

            <p>
                Estado: Completado
            </p>

            <button>
                Descargar PDF
            </button>
        </div>

    </section>

    <section class="recommendations">

        <h2>Recomendaciones</h2>

        <ul>
            <li>Implementar autenticación multifactor.</li>
            <li>Actualizar software y servidores.</li>
            <li>Aplicar políticas de contraseñas robustas.</li>
            <li>Revisar privilegios de usuarios administradores.</li>
            <li>Configurar copias de seguridad automáticas.</li>
        </ul>

    </section>

    <footer id="contacto">

        <p>
            © <?php echo date('Y'); ?> CyberAudit Pro.
            Todos los derechos reservados.
        </p>

    </footer>

</body>
</html>