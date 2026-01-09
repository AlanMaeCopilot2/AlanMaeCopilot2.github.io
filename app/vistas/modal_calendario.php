<?php
/**
 * Modal de Calendario Descargable
 * Se incluye en dashboard.php
 */
?>

<div id="modalCalendario" class="ventana-modal-calendario" style="display:none;">
    <div class="contenido-calendario">
        <!-- Cerrar botón -->
        <button class="btn-cerrar-calendario" onclick="cerrarModalCalendario()">✕</button>
        
        <!-- Encabezado con logo -->
        <div class="header-calendario">
            <div class="logo-calendario">
                <span style="font-size: 2.5em;">📋</span>
                <span style="font-size: 1.5em; margin-left: 10px;">MyReminder</span>
            </div>
        </div>

        <!-- Panel de filtros -->
        <div class="panel-filtros-calendario">
            <div class="filtro-item">
                <label>Filtrar por Mes:</label>
                <input type="month" id="filtroMes" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-family: Poppins;">
            </div>
            
            <div class="filtro-item">
                <label>Filtrar por Tipo:</label>
                <select id="filtroTipo" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-family: Poppins;">
                    <option value="">-- Todos los tipos --</option>
                    <option value="1">🛂 Pasaporte</option>
                    <option value="2">🆔 Cédula de Identidad</option>
                    <option value="3">🚗 Licencia de Conductor</option>
                    <option value="4">✈️ Visa</option>
                    <option value="5">🎓 Títulos y Diplomas</option>
                    <option value="6">📋 Actas</option>
                    <option value="7">⚖️ Poderes Legales</option>
                </select>
            </div>
            
            <button id="btnAplicarFiltros" class="btn-aplicar-filtros" onclick="aplicarFiltrosCalendario()">
                🔍 Aplicar Filtros
            </button>
        </div>

        <!-- Calendario -->
        <div id="calendarioContenedor" class="calendario-contenedor">
            <div id="calendarioGrid" class="calendario-grid">
                <!-- Se genera dinámicamente -->
            </div>
        </div>

        <!-- Botón descargar -->
        <button id="btnDescargarCalendario" class="btn-descargar-calendario" onclick="descargarCalendarioComoImagen()">
            ⬇️ Descargar Calendario
        </button>
    </div>
</div>

<style>
    .ventana-modal-calendario {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10000;
        padding: 20px;
    }

    .contenido-calendario {
        background: white;
        border-radius: 12px;
        width: 100%;
        max-width: 900px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        padding: 30px;
        position: relative;
    }

    .btn-cerrar-calendario {
        position: absolute;
        top: 15px;
        right: 15px;
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #999;
        z-index: 10001;
    }

    .btn-cerrar-calendario:hover {
        color: #333;
    }

    .header-calendario {
        text-align: left;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #667eea;
    }

    .logo-calendario {
        display: flex;
        align-items: center;
        font-weight: 700;
        color: #333;
        font-size: 1.8em;
        font-family: Poppins;
    }

    .panel-filtros-calendario {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 15px;
        margin-bottom: 30px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
        align-items: flex-end;
    }

    .filtro-item {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .filtro-item label {
        font-weight: 600;
        color: #333;
        font-size: 0.95em;
    }

    .filtro-item input,
    .filtro-item select {
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-family: Poppins;
        font-size: 0.95em;
    }

    .btn-aplicar-filtros {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        font-family: Poppins;
        transition: all 0.3s;
    }

    .btn-aplicar-filtros:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .calendario-contenedor {
        background: white;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #e0e0e0;
        margin-bottom: 20px;
        min-height: 300px;
    }

    .calendario-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
        font-family: Poppins;
    }

    .dia-calendario {
        aspect-ratio: 1;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 8px;
        font-size: 0.85em;
        background: white;
        overflow: hidden;
    }

    .dia-numero {
        font-weight: 700;
        color: #333;
        margin-bottom: 4px;
    }

    .dia-evento {
        font-size: 0.7em;
        background: #667eea;
        color: white;
        padding: 2px 4px;
        border-radius: 3px;
        margin: 2px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .dia-evento.vencido {
        background: #F44336;
    }

    .dia-evento.urgente {
        background: #FF5722;
    }

    .dia-evento.proximo {
        background: #FFC107;
        color: #333;
    }

    .dia-vacio {
        background: #fafafa;
        border-color: #f0f0f0;
    }

    .btn-descargar-calendario {
        width: 100%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 14px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 1.05em;
        cursor: pointer;
        font-family: Poppins;
        transition: all 0.3s;
    }

    .btn-descargar-calendario:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    @media (max-width: 768px) {
        .panel-filtros-calendario {
            grid-template-columns: 1fr;
        }
        
        .contenido-calendario {
            padding: 20px;
        }
    }
</style>

<script>
    /**
     * Abre el modal del calendario
     */
    function abrirModalCalendario() {
        document.getElementById('modalCalendario').style.display = 'flex';
        const hoy = new Date();
        const mesActual = hoy.toISOString().split('T')[0].slice(0, 7);
        document.getElementById('filtroMes').value = mesActual;
        aplicarFiltrosCalendario();
    }

    /**
     * Cierra el modal del calendario
     */
    function cerrarModalCalendario() {
        document.getElementById('modalCalendario').style.display = 'none';
    }

    /**
     * Aplicar filtros y generar calendario
     */
    function aplicarFiltrosCalendario() {
        const mes = document.getElementById('filtroMes').value;
        const tipo = document.getElementById('filtroTipo').value;
        
        let url = '../../app/ajax/obtener_documentos_filtrados.php?';
        if (mes) url += 'mes=' + mes;
        if (tipo) url += '&tipo=' + tipo;

        fetch(url)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    generarCalendario(data.documentos, mes);
                }
            })
            .catch(error => console.error('Error:', error));
    }

    /**
     * Generar el calendario HTML
     */
    function generarCalendario(documentos, mesStr) {
        const [year, month] = mesStr.split('-').map(Number);
        const primerDia = new Date(year, month - 1, 1);
        const ultimoDia = new Date(year, month, 0);
        const diasMes = ultimoDia.getDate();
        const diaInicio = primerDia.getDay();

        let html = '';
        
        // Headers de días de la semana
        const diasSemana = ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'];
        diasSemana.forEach(dia => {
            html += `<div style="font-weight: 700; text-align: center; padding: 8px; background: #667eea; color: white; border-radius: 4px;">${dia}</div>`;
        });

        // Días vacíos antes del 1
        for (let i = 0; i < diaInicio; i++) {
            html += `<div class="dia-calendario dia-vacio"></div>`;
        }

        // Días del mes
        for (let dia = 1; dia <= diasMes; dia++) {
            const fecha = `${year}-${String(month).padStart(2, '0')}-${String(dia).padStart(2, '0')}`;
            const eventosDia = documentos.filter(doc => doc.fecha_vencimiento === fecha);
            
            html += `<div class="dia-calendario">
                <div class="dia-numero">${dia}</div>`;
            
            eventosDia.forEach(doc => {
                let clase = 'dia-evento';
                if (doc.estado_documento_id == 3) clase += ' vencido';
                else if (doc.estado_documento_id == 2) clase += ' urgente';
                
                html += `<div class="${clase}" title="${doc.tipo_nombre}">${doc.tipo_nombre}</div>`;
            });
            
            html += `</div>`;
        }

        document.getElementById('calendarioGrid').innerHTML = html;
    }

    /**
     * Descargar calendario como imagen
     */
    function descargarCalendarioComoImagen() {
        // Verificar si html2canvas está disponible
        if (typeof html2canvas === 'undefined') {
            // Cargar html2canvas dinámicamente
            const script = document.createElement('script');
            script.src = 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js';
            script.onload = () => generarDescarga();
            document.head.appendChild(script);
        } else {
            generarDescarga();
        }
    }

    function generarDescarga() {
        const elemento = document.querySelector('.contenido-calendario');
        const botonDescargar = document.getElementById('btnDescargarCalendario');
        const botonCerrar = document.querySelector('.btn-cerrar-calendario');
        
        // Ocultar botones temporalmente
        botonDescargar.style.display = 'none';
        botonCerrar.style.display = 'none';

        html2canvas(elemento, {
            scale: 2,
            backgroundColor: '#ffffff',
            logging: false
        }).then(canvas => {
            // Restaurar botones
            botonDescargar.style.display = 'block';
            botonCerrar.style.display = 'block';

            // Crear descarga
            const link = document.createElement('a');
            link.href = canvas.toDataURL('image/png');
            const fecha = new Date().toLocaleDateString('es-ES').replace(/\//g, '-');
            link.download = `Calendario-MyReminder-${fecha}.png`;
            link.click();
        }).catch(error => {
            console.error('Error generando imagen:', error);
            botonDescargar.style.display = 'block';
            botonCerrar.style.display = 'block';
            alert('Error al generar la imagen del calendario');
        });
    }

    // Cerrar modal al hacer clic afuera
    document.addEventListener('click', (e) => {
        const modal = document.getElementById('modalCalendario');
        if (e.target === modal) {
            cerrarModalCalendario();
        }
    });
</script>
