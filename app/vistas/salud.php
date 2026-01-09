<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salud & Médico - MyReminder</title>
    <link rel="stylesheet" href="../../public/css/style.css">
    <style>
        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f8f9fa;
            --text-primary: #222222;
            --text-secondary: #666666;
            --border-color: #e0e0e0;
            --shadow: rgba(0,0,0,0.1);
        }

        body.tema-oscuro {
            --bg-primary: #1a1a1a;
            --bg-secondary: #2a2a2a;
            --text-primary: #e0e0e0;
            --text-secondary: #b0b0b0;
            --border-color: #444444;
            --shadow: rgba(0,0,0,0.5);
        }

        .btn-tema {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            border: none;
            padding: 10px 16px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9em;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            font-family: 'Poppins', sans-serif;
            white-space: nowrap;
            min-width: auto;
            width: auto;
        }

        .btn-tema:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .btn-tema:active {
            transform: translateY(0);
        }

        body {
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            transition: background-color 0.3s ease, color 0.3s ease;
            min-height: 100vh;
            padding: 40px 20px;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background-image: linear-gradient(135deg, rgba(33, 150, 243, 0.15), rgba(25, 118, 210, 0.15)),
                              url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=800');
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }
        .contenedor-salud {
            max-width: 1200px;
            margin: 0 auto;
        }
        .encabezado-salud {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            padding: 25px 30px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px var(--shadow);
            margin-bottom: 0;
        }
        .encabezado-salud h1 {
            margin: 0;
            color: white;
            font-size: 2.2em;
            font-weight: 700;
        }
        .btn-volver {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
            padding: 10px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1em;
        }
        .btn-volver:hover {
            background: rgba(255,255,255,0.3);
            transform: translateX(-3px);
        }
        .caja-contenido {
            background: white;
            border-radius: 0 0 12px 12px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            margin-bottom: 40px;
        }
        .grid-categorias {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        .boton-categoria {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 15px;
            padding: 35px 25px;
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
            text-align: center;
        }
        .boton-categoria:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(33, 150, 243, 0.5);
        }
        .icono-categoria {
            font-size: 4em;
            line-height: 1;
        }
        .nombre-categoria {
            font-size: 1.1em;
            line-height: 1.4;
            font-weight: 600;
        }
        .mensaje-placeholder {
            text-align: center;
            color: #999;
            padding: 20px;
            font-size: 1.05em;
            font-style: italic;
        }
    </style>
</head>
<body>
    <!-- Botón de Tema -->
    <button id="btnTema" class="btn-tema" onclick="alternarTema()">
        <span id="iconoTema">🌙</span>
        <span id="textoTema">Oscuro</span>
    </button>

    <div class="contenedor-salud">
        <!-- Encabezado -->
        <div class="encabezado-salud">
            <h1>⚕️ Salud & Médico</h1>
            <a href="dashboard.php" class="btn-volver">← Volver al Dashboard</a>
        </div>

        <!-- Caja de contenido blanca -->
        <div class="caja-contenido">
            <!-- Grid de categorías -->
            <div class="grid-categorias">
                <button class="boton-categoria">
                    <div class="icono-categoria">👨‍⚕️</div>
                    <div class="nombre-categoria">Médicos & Especialistas</div>
                </button>
                <button class="boton-categoria">
                    <div class="icono-categoria">🏥</div>
                    <div class="nombre-categoria">Seguros Médicos</div>
                </button>
                <button class="boton-categoria">
                    <div class="icono-categoria">💉</div>
                    <div class="nombre-categoria">Vacunas & Inmunización</div>
                </button>
                <button class="boton-categoria">
                    <div class="icono-categoria">🔬</div>
                    <div class="nombre-categoria">Exámenes & Laboratorios</div>
                </button>
            </div>

            <p class="mensaje-placeholder">
                📌 Esta sección está en desarrollo. Pronto podrás gestionar tu información médica y de salud.
            </p>
        </div>
    </div>

    <script>
        /**
         * Alternar entre tema claro y oscuro
         */
        function alternarTema() {
            const body = document.body;
            const btnTema = document.getElementById('btnTema');
            const iconoTema = document.getElementById('iconoTema');
            const textoTema = document.getElementById('textoTema');
            
            if (body.classList.contains('tema-oscuro')) {
                body.classList.remove('tema-oscuro');
                localStorage.setItem('tema', 'claro');
                iconoTema.textContent = '🌙';
                textoTema.textContent = 'Oscuro';
            } else {
                body.classList.add('tema-oscuro');
                localStorage.setItem('tema', 'oscuro');
                iconoTema.textContent = '☀️';
                textoTema.textContent = 'Claro';
            }
        }

        // Cargar tema guardado al iniciar
        window.addEventListener('load', () => {
            const temaSavedado = localStorage.getItem('tema') || 'claro';
            const body = document.body;
            const iconoTema = document.getElementById('iconoTema');
            const textoTema = document.getElementById('textoTema');
            
            if (temaSavedado === 'oscuro') {
                body.classList.add('tema-oscuro');
                iconoTema.textContent = '☀️';
                textoTema.textContent = 'Claro';
            }
        });

        function irADashboard() {
            window.location.href = 'dashboard.php';
        }
    </script>
</body>
</html>
