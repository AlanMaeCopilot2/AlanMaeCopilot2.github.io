<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

// Obtener información del usuario
$usuario_nombre = isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : 'Usuario';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyReminder - Dashboard</title>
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

        body {
            color: var(--text-primary);
            transition: background-color 0.3s ease, color 0.3s ease;
            background-image: linear-gradient(135deg, rgba(102, 126, 234, 0.15), rgba(118, 75, 162, 0.15)),
                              url('https://images.unsplash.com/photo-1557672172-298e090d0f80?w=800');
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
            min-height: 100vh;
        }

        body.tema-oscuro {
            background-image: linear-gradient(135deg, rgba(26, 26, 26, 0.95), rgba(42, 42, 42, 0.95)),
                              url('https://images.unsplash.com/photo-1557672172-298e090d0f80?w=800');
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .btn-tema {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            border: none;
            padding: 12px 20px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1em;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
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

        .encabezado-dashboard {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            margin-bottom: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px var(--shadow);
            position: relative;
            overflow: visible;
        }

        .encabezado-dashboard::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            z-index: 0;
        }

        .contenedor-flex {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            gap: 25px;
            align-items: center;
            width: 100%;
        }

        .contenedor-flex h1 {
            font-size: 3.5em;
            margin: 0;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .contenedor-flex p {
            font-size: 1.4em;
            margin: 0;
            opacity: 0.95;
        }

        .contenedor-busqueda {
            position: relative;
            flex: 1;
            width: 100%;
            max-width: 800px;
            z-index: 10;
        }

        .input-busqueda {
            width: 100%;
            padding: 16px 24px;
            border: none;
            border-radius: 8px;
            font-size: 1.1em;
            font-family: 'Poppins', sans-serif;
            background: rgba(255, 255, 255, 0.95);
            color: #222;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .input-busqueda:focus {
            outline: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            background: white;
        }

        .input-busqueda::placeholder {
            color: #999;
        }

        .contenedor-resultados {
            position: fixed;
            background: white;
            border-radius: 8px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
            max-height: 400px;
            overflow-y: auto;
            display: none;
            z-index: 9998;
            width: 100%;
            max-width: 800px;
            left: 50%;
            transform: translateX(-50%);
        }

        .contenedor-resultados.activo {
            display: block;
        }

        .resultado-item {
            padding: 15px 20px;
            border-bottom: 1px solid #e0e0e0;
            cursor: pointer;
            transition: background 0.2s ease;
            color: #333;
        }

        .resultado-item:hover {
            background: #f0f0f0;
        }

        .resultado-item:last-child {
            border-bottom: none;
        }

        .resultado-tipo {
            font-weight: 600;
            color: #667eea;
            font-size: 0.9em;
            margin-bottom: 3px;
        }

        .resultado-numero {
            color: #666;
            font-size: 0.95em;
        }
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin-top: 12px;
            font-size: 1em;
            transition: all 0.3s ease;
        }
        .btn-cerrar-sesion:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.05);
        }
        .contenedor-pagina {
            max-width: 1400px;
            margin: 80px auto 0;
            padding: 0 30px;
        }
        .seccion-avisos, .seccion-dominios {
            background: var(--bg-primary);
            padding: 40px;
            margin-bottom: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px var(--shadow);
        }
        .seccion-avisos h2, .seccion-dominios h2 {
            margin-top: 0;
            color: var(--text-primary);
            border-bottom: 3px solid #667eea;
            padding-bottom: 15px;
            font-size: 1.8em;
            font-weight: 700;
        }
        .contenedor-avisos {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .alerta-documento {
            background: var(--bg-secondary);
            padding: 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .alerta-documento:hover {
            background: var(--bg-primary);
            box-shadow: 0 4px 12px var(--shadow);
        }
        .contenido-alerta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
        }
        .contenido-alerta strong {
            font-size: 1.2em;
            color: var(--text-primary);
        }
        .aviso-verde {
            background: #c8e6c9;
            color: #2e7d32;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            font-size: 1.1em;
            font-weight: 500;
        }
        .grid-dominios {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .boton-dominio {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            padding: 40px 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: 600;
            transition: all 0.3s ease;
            min-height: 240px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        .boton-dominio:hover:not(:disabled) {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
        }
        .icono-dominio {
            font-size: 4.5em;
            line-height: 1;
        }
        .nombre-dominio {
            font-size: 1.2em;
            line-height: 1.4;
            font-weight: 600;
        }

        .boton-calendario-rapido {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1em;
            font-family: Poppins;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .boton-calendario-rapido:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .btn-perfil {
            position: fixed;
            top: 20px;
            right: 220px;
            z-index: 9999;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            border: none;
            padding: 12px 20px;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1em;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Poppins', sans-serif;
            white-space: nowrap;
            min-width: auto;
            width: auto;
        }

        .btn-perfil:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .menu-perfil {
            position: fixed;
            top: 75px;
            right: 190px;
            background: var(--bg-primary);
            border-radius: 8px;
            box-shadow: 0 8px 25px var(--shadow);
            z-index: 9999;
            display: none;
            min-width: 220px;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .menu-perfil.activo {
            display: block;
        }

        .menu-perfil-header {
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-color);
            background: var(--bg-secondary);
        }

        .menu-perfil-header p {
            margin: 0;
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.95em;
        }

        .menu-perfil-header small {
            color: var(--text-secondary);
            font-size: 0.85em;
        }

        .menu-perfil-item {
            padding: 12px 20px;
            cursor: pointer;
            color: var(--text-primary);
            text-decoration: none;
            display: block;
            transition: all 0.2s ease;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95em;
        }

        .menu-perfil-item:hover {
            background: var(--bg-secondary);
            color: #667eea;
        }

        .menu-perfil-item.peligro:hover {
            background: #fff5f5;
            color: #e53e3e;
        }

        .menu-perfil-separator {
            height: 1px;
            background: var(--border-color);
            margin: 5px 0;
        }

        body.tema-oscuro .menu-perfil {
            background: var(--bg-primary);
        }

        body.tema-oscuro .menu-perfil-header {
            background: var(--bg-secondary);
            border-bottom-color: var(--border-color);
        }

        body.tema-oscuro .menu-perfil-header p {
            color: var(--text-primary);
        }

        body.tema-oscuro .menu-perfil-header small {
            color: var(--text-secondary);
        }

        body.tema-oscuro .menu-perfil-item {
            color: var(--text-primary);
        }

        body.tema-oscuro .menu-perfil-item:hover {
            background: var(--bg-secondary);
            color: #667eea;
        }

        body.tema-oscuro .menu-perfil-separator {
            background: var(--border-color);
        }
    </style>
</head>
<body>
    <!-- Botón de Tema -->
    <button id="btnTema" class="btn-tema" onclick="alternarTema()">
        <span id="iconoTema">🌙</span>
        <span id="textoTema">Oscuro</span>
    </button>

    <!-- Botón de Perfil (Flotante) -->
    <button id="btnPerfil" class="btn-perfil" onclick="toggleMenuPerfil()">
        <span>👤</span>
        <span id="nombreUsuarioBtn"><?php echo htmlspecialchars($usuario_nombre); ?></span>
    </button>

    <!-- Menú Desplegable de Perfil -->
    <div id="menuPerfil" class="menu-perfil">
        <div class="menu-perfil-header">
            <p><?php echo htmlspecialchars($usuario_nombre); ?></p>
            <small>Mi Cuenta</small>
        </div>
        <button class="menu-perfil-item" onclick="editarPerfil()" title="Próximamente">
            ⚙️ Editar Perfil
        </button>
        <div class="menu-perfil-separator"></div>
        <a href="../../app/ajax/logout.php" class="menu-perfil-item peligro">
            🚪 Cerrar Sesión
        </a>
    </div>

    <div class="contenedor-pagina">
        <!-- Encabezado -->
        <header class="encabezado-dashboard">
            <div class="contenedor-flex">
                <div>
                    <h1>📋 MyReminder</h1>
                    <p>Sistema de Gestión de Documentos Personales</p>
                </div>
                
                <!-- Buscador de Documentos -->
                <div class="contenedor-busqueda" style="position: relative;">
                    <input 
                        type="text" 
                        id="inputBusqueda" 
                        class="input-busqueda" 
                        placeholder="🔍 Buscar documento (ej: cédula, pasaporte...)"
                        autocomplete="off"
                    >
                    <div id="contenedorResultados" class="contenedor-resultados"></div>
                </div>
            </div>
        </header>

        <!-- Sección de Avisos -->
        <section class="seccion-avisos">
            <h2>⚠️ Avisos de Vencimiento</h2>
            <div id="contenedor-avisos" class="contenedor-avisos">
                <p style="text-align:center;color:#666;">Cargando avisos...</p>
            </div>
        </section>

        <!-- Sección de Dominios/Categorías -->
        <section class="seccion-dominios">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0;">📂 Mis Dominios</h2>
                <button class="boton-calendario-rapido" onclick="abrirModalCalendario()">
                    📅 Generar Calendario
                </button>
            </div>
            <div class="grid-dominios">
                <!-- Botón: Legal e Identidad -->
                <button class="boton-dominio" onclick="irADominio('legal_identidad.php', 'Legal e Identidad')">
                    <div class="icono-dominio">🆔</div>
                    <div class="nombre-dominio">Legal e<br>Identidad</div>
                </button>

                <!-- Botón: Salud (placeholder para expansión futura) -->
                <button class="boton-dominio" onclick="irADominio('salud.php', 'Salud & Médico')">
                    <div class="icono-dominio">⚕️</div>
                    <div class="nombre-dominio">Salud &<br>Médico</div>
                </button>

                <!-- Botón: Propiedades (placeholder para expansión futura) -->
                <button class="boton-dominio" onclick="irADominio('propiedades.php', 'Propiedades')">
                    <div class="icono-dominio">🏠</div>
                    <div class="nombre-dominio">Propiedades &<br>Inmuebles</div>
                </button>

                <!-- Botón: Vehículos (placeholder para expansión futura) -->
                <button class="boton-dominio" onclick="irADominio('vehiculos.php', 'Vehículos')">
                    <div class="icono-dominio">🚗</div>
                    <div class="nombre-dominio">Vehículos &<br>Transporte</div>
                </button>
            </div>
        </section>
    </div>

    <script>
        /**
         * Toggle del menú de perfil
         */
        function toggleMenuPerfil() {
            const menu = document.getElementById('menuPerfil');
            menu.classList.toggle('activo');
        }

        /**
         * Cerrar menú de perfil cuando se hace clic afuera
         */
        document.addEventListener('click', function(event) {
            const menu = document.getElementById('menuPerfil');
            const btnPerfil = document.getElementById('btnPerfil');
            
            if (!menu.contains(event.target) && !btnPerfil.contains(event.target)) {
                menu.classList.remove('activo');
            }
        });

        /**
         * Editar perfil (pendiente)
         */
        function editarPerfil() {
            alert('La función de editar perfil está en desarrollo');
        }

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

        /**
         * Búsqueda de documentos
         */
        let todosDocumentos = [];

        function inicializarBuscador() {
            const inputBusqueda = document.getElementById('inputBusqueda');
            const contenedorResultados = document.getElementById('contenedorResultados');

            // Cargar todos los documentos
            fetch('../../app/ajax/documento_listar.php')
                .then(res => res.json())
                .then(documentos => {
                    todosDocumentos = documentos || [];
                })
                .catch(error => console.error('Error cargando documentos:', error));

            // Event listener para búsqueda
            inputBusqueda.addEventListener('input', (e) => {
                const termino = e.target.value.toLowerCase().trim();

                if (termino.length === 0) {
                    contenedorResultados.classList.remove('activo');
                    return;
                }

                const resultados = todosDocumentos.filter(doc => {
                    const tipo = (doc.tipo_nombre || '').toLowerCase();
                    const numero = (doc.numero || '').toLowerCase();
                    return tipo.includes(termino) || numero.includes(termino);
                });

                if (resultados.length === 0) {
                    contenedorResultados.innerHTML = '<div class="resultado-item">Sin resultados</div>';
                } else {
                    contenedorResultados.innerHTML = resultados.map(doc => `
                        <div class="resultado-item" onclick="abrirDocumento(${doc.id_documento}, '${doc.tipo_documento_id}')">
                            <div class="resultado-tipo">${doc.tipo_nombre || 'Sin tipo'}</div>
                            <div class="resultado-numero">📄 ${doc.numero || 'Sin número'}</div>
                        </div>
                    `).join('');
                }

                // Calcular y posicionar el contenedor de resultados
                const rect = inputBusqueda.getBoundingClientRect();
                const top = rect.bottom + 8; // 8px de espacio bajo el input
                contenedorResultados.style.top = top + 'px';

                contenedorResultados.classList.add('activo');
            });

            // Cerrar resultados al hacer clic afuera
            document.addEventListener('click', (e) => {
                if (!e.target.closest('.contenedor-busqueda')) {
                    contenedorResultados.classList.remove('activo');
                }
            });
        }

        function abrirDocumento(idDocumento, tipoDocumentoId) {
            // Redirigir a legal_identidad.php con el documento específico
            window.location.href = 'legal_identidad.php?tipo=' + tipoDocumentoId;
        }

        /**
         * Ir a una sección de dominio
         */
        function irADominio(url, nombre) {
            window.location.href = url;
        }

        /**
         * Cargar y mostrar avisos de vencimiento
         */
        function cargarAvisos() {
            fetch('../../app/ajax/documento_alertas.php')
                .then(res => res.json())
                .then(documentos => {
                    console.log('DEBUG - Alertas recibidas:', documentos);
                    const contenedor = document.getElementById('contenedor-avisos');
                    
                    if (!Array.isArray(documentos) || documentos.length === 0) {
                        contenedor.innerHTML = `
                            <div class="aviso-verde">
                                <p>✓ No hay documentos próximos a vencer en los próximos 30 días</p>
                            </div>
                        `;
                        return;
                    }

                    let html = '';
                    documentos.forEach(doc => {
                        const diasRestantes = doc.dias_restantes || 0;
                        let colorAlerta = '#4CAF50'; // Verde
                        let tipoAlerta = 'Vigente';
                        let textoAlerta = '';

                        if (diasRestantes < 0) {
                            colorAlerta = '#F44336'; // Rojo - Vencido
                            const diasVencidos = Math.abs(diasRestantes);
                            tipoAlerta = 'VENCIDO';
                            textoAlerta = `Hace ${diasVencidos} día${diasVencidos > 1 ? 's' : ''}`;
                        } else if (diasRestantes <= 7) {
                            colorAlerta = '#FF5722'; // Naranja - Urgente
                            tipoAlerta = 'URGENTE';
                            textoAlerta = `${diasRestantes} día${diasRestantes > 1 ? 's' : ''}`;
                        } else if (diasRestantes <= 30) {
                            colorAlerta = '#FFC107'; // Amarillo - Próximo
                            tipoAlerta = 'PRÓXIMO';
                            textoAlerta = `${diasRestantes} día${diasRestantes > 1 ? 's' : ''}`;
                        }

                        html += `
                            <div class="alerta-documento" style="border-left: 5px solid ${colorAlerta};">
                                <div class="contenido-alerta">
                                    <div>
                                        <strong>${doc.tipo_nombre}</strong>
                                        <p style="margin:5px 0;font-size:0.9em;color:#666;">
                                            Número: ${doc.numero || 'N/A'} | Vence: ${doc.fecha_vencimiento || 'N/A'}
                                        </p>
                                    </div>
                                    <p style="margin:0;color:${colorAlerta};font-weight:bold;">
                                        ${tipoAlerta}${textoAlerta ? ' - ' + textoAlerta : ''}
                                    </p>
                                </div>
                            </div>
                        `;
                    });

                    contenedor.innerHTML = html;
                })
                .catch(error => {
                    console.error('ERROR en fetch de alertas:', error);
                    document.getElementById('contenedor-avisos').innerHTML = 
                        '<p style="color:red;">✗ Error al cargar avisos</p>';
                });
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
            
            cargarAvisos();
            inicializarBuscador();
        });
        
        // Recargar avisos cada 5 minutos
        setInterval(cargarAvisos, 5 * 60 * 1000);
    </script>

    <!-- Modal Calendario -->
    <?php include 'modal_calendario.php'; ?>
</body>
</html>