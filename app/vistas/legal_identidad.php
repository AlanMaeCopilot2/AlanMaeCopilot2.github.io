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
    <title>Legal e Identidad - MyReminder</title>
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
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            transition: background-color 0.3s ease, color 0.3s ease;
            min-height: 100vh;
            padding: 40px 20px;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            background-image: linear-gradient(135deg, rgba(102, 126, 234, 0.15), rgba(118, 75, 162, 0.15)),
                              url('https://images.unsplash.com/photo-1495521821757-a1efb6729352?w=800');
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

        .contenedor-legal {
            max-width: 1200px;
            margin: 0 auto;
        }
        .encabezado-legal {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px 30px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            margin-bottom: 0;
        }
        .encabezado-legal h1 {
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
            background: var(--bg-primary);
            border-radius: 0 0 12px 12px;
            padding: 40px;
            box-shadow: 0 4px 20px var(--shadow);
            margin-bottom: 40px;
        }
        .grid-documentos {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        .boton-tipo-documento {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 15px;
            padding: 35px 20px;
            background: var(--bg-primary);
            border: 3px solid #e0e0e0;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px var(--shadow);
            min-height: 200px;
            color: var(--text-primary);
        }
        body.tema-oscuro .boton-tipo-documento {
            border-color: #444444;
        }
        .boton-tipo-documento:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px var(--shadow);
        }
        .icono-tipo {
            font-size: 3.5em;
            line-height: 1;
        }
        .nombre-tipo {
            text-align: center;
            font-size: 1.05em;
            line-height: 1.4;
            color: var(--text-primary);
            font-weight: 600;
        }
        /* Colores por tipo de documento */
        .tipo-pasaporte { border-top: 4px solid #1976D2; }
        .tipo-cedula { border-top: 4px solid #F57C00; }
        .tipo-licencia { border-top: 4px solid #388E3C; }
        .tipo-visa { border-top: 4px solid #7B1FA2; }
        .tipo-titulos { border-top: 4px solid #5E35B1; }
        .tipo-actas { border-top: 4px solid #C62828; }
        .tipo-poderes { border-top: 4px solid #00838F; }

        /* Resaltado para botón seleccionado */
        .boton-tipo-documento.seleccionado {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
        }

        body.tema-oscuro .boton-tipo-documento.seleccionado {
            border-color: #667eea;
        }

        .ventana-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            overflow-y: auto;
        }
        .contenido-modal {
            background-color: var(--bg-primary);
            padding: 25px;
            border-radius: 8px;
            max-width: 1100px;
            width: 95%;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 4px 16px var(--shadow);
            color: var(--text-primary);
        }
        .encabezado-modal {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 12px;
        }
        .encabezado-modal h2 {
            margin: 0;
            color: var(--text-primary);
            flex: 1;
            font-size: 1.2em;
        }
        .btn-cerrar-modal {
            background: none;
            border: none;
            font-size: 1.5em;
            cursor: pointer;
            color: var(--text-secondary);
            padding: 0;
            width: 30px;
            height: 30px;
        }
        .btn-cerrar-modal:hover {
            color: var(--text-primary);
        }
        .tabla-documentos {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            background: var(--bg-primary);
        }
        .tabla-documentos th {
            background: var(--bg-secondary);
            padding: 12px 15px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #667eea;
            color: var(--text-primary);
            font-size: 0.95em;
        }
        .tabla-documentos td {
            padding: 10px 15px;
            border-bottom: 1px solid var(--border-color);
            word-break: break-word;
            color: var(--text-primary);
        }
        .tabla-documentos tr:hover {
            background: var(--bg-secondary) !important;
        }
        .tabla-documentos tbody tr:nth-child(even) {
            background: var(--bg-secondary);
        }
        .tabla-documentos tbody tr:nth-child(odd) {
            background: var(--bg-primary);
        }
        .btn-agregar, .btn-editar, .btn-borrar {
            padding: 8px 14px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 5px;
            font-weight: bold;
            font-size: 0.85em;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        .btn-agregar {
            background: #4CAF50;
            color: white;
            margin-bottom: 20px;
            width: 100%;
            padding: 14px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.05em;
            transition: all 0.3s ease;
        }
        .btn-agregar:hover {
            background: #388E3C;
            transform: scale(1.02);
        }
        .btn-editar-pequeño, .btn-borrar-pequeño {
            padding: 8px;
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-left: 5px;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.2s ease;
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
        }
        .btn-editar-pequeño {
            background: #FFC107;
            color: black;
        }
        .btn-editar-pequeño:hover {
            background: #e0a800;
            transform: scale(1.1);
        }
        .btn-borrar-pequeño {
            background: #F44336;
        }
        .btn-borrar-pequeño:hover {
            background: #da190b;
            transform: scale(1.1);
        }
        .formulario-documento {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .formulario-documento input,
        .formulario-documento select,
        .formulario-documento textarea {
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            font-family: 'Poppins', sans-serif;
            background: var(--bg-secondary);
            color: var(--text-primary);
            font-size: 0.95em;
        }
        .formulario-documento input::placeholder,
        .formulario-documento textarea::placeholder {
            color: var(--text-secondary);
        }
            grid-column: 1 / -1;
        }
        .campo-formulario {
            display: flex;
            flex-direction: column;
        }
        .campo-formulario label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #222;
            font-size: 1.05em;
        }
        .campo-formulario input,
        .campo-formulario select,
        .campo-formulario textarea {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: inherit;
            font-size: 1em;
        }
        .campo-formulario input:focus,
        .campo-formulario select:focus,
        .campo-formulario textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 8px rgba(102, 126, 234, 0.4);
        }
        .btn-guardar-documento {
            grid-column: 1 / -1;
            background: #667eea;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1.05em;
            transition: all 0.3s ease;
        }
        .btn-guardar-documento:hover {
            background: #764ba2;
            transform: scale(1.02);
        }
        #mensajeDocumento {
            margin-top: 10px;
        }
        .sin-documentos {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <!-- Botón de Tema -->
    <button id="btnTema" class="btn-tema" onclick="alternarTema()">
        <span id="iconoTema">🌙</span>
        <span id="textoTema">Oscuro</span>
    </button>

    <div class="contenedor-legal">
        <!-- Encabezado -->
        <div class="encabezado-legal">
            <h1>📑 Legal e Identidad</h1>
            <a href="dashboard.php" class="btn-volver">← Volver al Dashboard</a>
        </div>

        <!-- Caja de contenido blanca -->
        <div class="caja-contenido">
            <!-- Grid de tipos de documentos -->
            <div class="grid-documentos" id="grid-documentos">
                <!-- Se cargará dinámicamente con JavaScript -->
            </div>
        </div>
    </div>

    <!-- Modal para cada tipo de documento -->
    <div id="modal_1" class="ventana-modal">
        <div class="contenido-modal">
            <div class="encabezado-modal">
                <h2>🛂 Pasaporte</h2>
                <button class="btn-cerrar-modal" onclick="cerrarTipoDocumento(1)">✕</button>
            </div>
            <button class="btn-agregar" onclick="abrirModalDocumento(1)">+ Agregar Pasaporte</button>
            <table class="tabla-documentos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Número</th>
                        <th>País/Institución</th>
                        <th>Fecha Vencimiento</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla_1"></tbody>
            </table>
        </div>
    </div>

    <div id="modal_2" class="ventana-modal">
        <div class="contenido-modal">
            <div class="encabezado-modal">
                <h2>🆔 Cédula de Identidad</h2>
                <button class="btn-cerrar-modal" onclick="cerrarTipoDocumento(2)">✕</button>
            </div>
            <button class="btn-agregar" onclick="abrirModalDocumento(2)">+ Agregar Cédula</button>
            <table class="tabla-documentos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Número</th>
                        <th>País/Institución</th>
                        <th>Fecha Vencimiento</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla_2"></tbody>
            </table>
        </div>
    </div>

    <div id="modal_3" class="ventana-modal">
        <div class="contenido-modal">
            <div class="encabezado-modal">
                <h2>🚗 Licencia de Conducir</h2>
                <button class="btn-cerrar-modal" onclick="cerrarTipoDocumento(3)">✕</button>
            </div>
            <button class="btn-agregar" onclick="abrirModalDocumento(3)">+ Agregar Licencia</button>
            <table class="tabla-documentos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Número</th>
                        <th>País/Institución</th>
                        <th>Fecha Vencimiento</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla_3"></tbody>
            </table>
        </div>
    </div>

    <div id="modal_4" class="ventana-modal">
        <div class="contenido-modal">
            <div class="encabezado-modal">
                <h2>✈️ Visa</h2>
                <button class="btn-cerrar-modal" onclick="cerrarTipoDocumento(4)">✕</button>
            </div>
            <button class="btn-agregar" onclick="abrirModalDocumento(4)">+ Agregar Visa</button>
            <table class="tabla-documentos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Número</th>
                        <th>País/Institución</th>
                        <th>Fecha Vencimiento</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla_4"></tbody>
            </table>
        </div>
    </div>

    <div id="modal_5" class="ventana-modal">
        <div class="contenido-modal">
            <div class="encabezado-modal">
                <h2>🎓 Títulos y Diplomas</h2>
                <button class="btn-cerrar-modal" onclick="cerrarTipoDocumento(5)">✕</button>
            </div>
            <button class="btn-agregar" onclick="abrirModalDocumento(5)">+ Agregar Título</button>
            <table class="tabla-documentos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Número</th>
                        <th>País/Institución</th>
                        <th>Fecha Vencimiento</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla_5"></tbody>
            </table>
        </div>
    </div>

    <div id="modal_6" class="ventana-modal">
        <div class="contenido-modal">
            <div class="encabezado-modal">
                <h2>📋 Actas</h2>
                <button class="btn-cerrar-modal" onclick="cerrarTipoDocumento(6)">✕</button>
            </div>
            <button class="btn-agregar" onclick="abrirModalDocumento(6)">+ Agregar Acta</button>
            <table class="tabla-documentos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Número</th>
                        <th>País/Institución</th>
                        <th>Fecha Vencimiento</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla_6"></tbody>
            </table>
        </div>
    </div>

    <div id="modal_7" class="ventana-modal">
        <div class="contenido-modal">
            <div class="encabezado-modal">
                <h2>⚖️ Poderes Legales</h2>
                <button class="btn-cerrar-modal" onclick="cerrarTipoDocumento(7)">✕</button>
            </div>
            <button class="btn-agregar" onclick="abrirModalDocumento(7)">+ Agregar Poder</button>
            <table class="tabla-documentos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Número</th>
                        <th>País/Institución</th>
                        <th>Fecha Vencimiento</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla_7"></tbody>
            </table>
        </div>
    </div>

    <!-- Modal para agregar/editar documento -->
    <div id="modalDocumento" class="ventana-modal">
        <div class="contenido-modal">
            <div class="encabezado-modal">
                <h2>Documento</h2>
                <button class="btn-cerrar-modal" onclick="cerrarModalDocumento()">✕</button>
            </div>
            <form id="formDocumento">
                <input type="hidden" name="id_documento" id="id_documento">
                <input type="hidden" name="tipo_documento_id" id="tipo_documento_id" value="">
                
                <!-- Contenedor dinámico para campos -->
                <div class="formulario-documento">
                    <p style="text-align: center; color: #999;">Cargando campos...</p>
                </div>
            </form>
            <div id="mensajeDocumento"></div>
        </div>
    </div>

    <script src="../../public/js/documentos.js"></script>
    <script>
        /**
         * Alternar entre tema claro y oscuro
         */
        function alternarTema() {
            const body = document.body;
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

            cargarGridDocumentos();
        });

        /**
         * Cargar grid de tipos de documentos
         */
        const tiposData = [
            { id: 1, icono: '🛂', nombre: 'Pasaporte', clase: 'tipo-pasaporte' },
            { id: 2, icono: '🆔', nombre: 'Cédula de\nIdentidad', clase: 'tipo-cedula' },
            { id: 3, icono: '🚗', nombre: 'Licencia de\nConductor', clase: 'tipo-licencia' },
            { id: 4, icono: '✈️', nombre: 'Visa', clase: 'tipo-visa' },
            { id: 5, icono: '🎓', nombre: 'Títulos y\nDiplomas', clase: 'tipo-titulos' },
            { id: 6, icono: '📋', nombre: 'Actas', clase: 'tipo-actas' },
            { id: 7, icono: '⚖️', nombre: 'Poderes\nLegales', clase: 'tipo-poderes' }
        ];

        function cargarGridDocumentos() {
            const grid = document.getElementById('grid-documentos');
            grid.innerHTML = '';
            
            tiposData.forEach(tipo => {
                const boton = document.createElement('button');
                boton.className = `boton-tipo-documento ${tipo.clase}`;
                boton.innerHTML = `
                    <div class="icono-tipo">${tipo.icono}</div>
                    <div class="nombre-tipo">${tipo.nombre}</div>
                `;
                boton.onclick = () => abrirTipoDocumento(tipo.id);
                grid.appendChild(boton);
            });
        }

        window.addEventListener('load', cargarGridDocumentos);
    </script>
</body>
</html>
