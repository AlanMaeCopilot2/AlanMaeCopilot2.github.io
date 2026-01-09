/**
 * JavaScript para gestión de documentos personales
 * Maneja CRUDs, modales y tablas dinámicas
 */

// Variables globales
let tiposDocumento = [];
let estadosDocumento = [];
let documentoActual = null;
let camposDocumentos = {}; // Cache de campos por tipo

/**
 * Inicializar la página de documentos
 */
function inicializarDocumentos() {
    cargarMetadatos();
}

/**
 * Cargar tipos y estados de documentos
 */
function cargarMetadatos() {
    fetch('../ajax/documento_metadatos.php')
        .then(res => res.json())
        .then(data => {
            if (data.tipos) {
                tiposDocumento = data.tipos;
            }
            if (data.estados) {
                estadosDocumento = data.estados;
            }
        })
        .catch(error => console.error('Error cargando metadatos:', error));
}

/**
 * Abrir modal para agregar/editar documento
 */
function abrirModalDocumento(tipoDocumentoId, idDocumento = null) {
    documentoActual = { tipo_documento_id: tipoDocumentoId };
    
    const modal = document.getElementById('modalDocumento');
    const formulario = document.getElementById('formDocumento');
    
    formulario.reset();
    document.getElementById('id_documento').value = '';
    document.getElementById('tipo_documento_id').value = tipoDocumentoId;
    
    // Cargar campos dinámicos para este tipo
    fetch(`../ajax/documento_campos.php?tipo=${tipoDocumentoId}`)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                generarFormularioDinamico(data.campos, data.nombre);
                
                // Si es edición, cargar datos
                if (idDocumento) {
                    cargarDatosDocumento(idDocumento, tipoDocumentoId);
                }
            } else {
                console.error('Error cargando campos:', data.message);
            }
        })
        .catch(error => console.error('Error:', error));
    
    modal.style.display = 'flex';
}

/**
 * Generar formulario dinámico basado en campos
 * MEJORADO: Muestra claramente campos obligatorios
 */
function generarFormularioDinamico(campos, nombreTipo) {
    const contenedor = document.querySelector('.formulario-documento');
    if (!contenedor) return;
    
    let html = '';
    
    // Separar campos obligatorios y opcionales
    const obligatorios = {};
    const opcionales = {};
    
    for (const [nombreCampo, config] of Object.entries(campos)) {
        if (config.requerido) {
            obligatorios[nombreCampo] = config;
        } else {
            opcionales[nombreCampo] = config;
        }
    }
    
    // Primero mostrar obligatorios
    if (Object.keys(obligatorios).length > 0) {
        html += '<div style="grid-column: 1 / -1; background:#fff3cd; padding:10px; border-radius:4px; margin-bottom:10px; border-left:4px solid #ffc107;">';
        html += '<strong style="color:#856404;">✓ Campos Obligatorios</strong>';
        html += '</div>';
        
        for (const [nombreCampo, config] of Object.entries(obligatorios)) {
            html += generarCampoFormulario(nombreCampo, config, true);
        }
    }
    
    // Luego opcionales
    if (Object.keys(opcionales).length > 0) {
        html += '<div style="grid-column: 1 / -1; background:#e8f5e9; padding:10px; border-radius:4px; margin:15px 0 10px 0; border-left:4px solid #4caf50;">';
        html += '<strong style="color:#2e7d32;">Campos Opcionales</strong>';
        html += '</div>';
        
        for (const [nombreCampo, config] of Object.entries(opcionales)) {
            html += generarCampoFormulario(nombreCampo, config, false);
        }
    }
    
    // Botón de guardar (el estado se calcula automáticamente basado en la fecha de vencimiento)
    html += `
        <button type="submit" class="btn-guardar-documento" style="grid-column: 1 / -1;">💾 Guardar ${nombreTipo}</button>
    `;
    
    contenedor.innerHTML = html;
}

/**
 * Generar HTML para un campo individual
 */
function generarCampoFormulario(nombreCampo, config, obligatorio) {
    let html = '';
    const labelRequerido = obligatorio ? ' <span style="color:#d32f2f;font-weight:bold;">*</span>' : '';
    const required = obligatorio ? ' required' : '';
    const placeholder = obligatorio ? ' (obligatorio)' : ' (opcional)';
    
    if (config.tipo === 'textarea') {
        html = `
            <div class="campo-formulario">
                <label>${config.label}${labelRequerido}</label>
                <textarea name="${nombreCampo}" rows="3"${required} placeholder="${config.label}${placeholder}"></textarea>
            </div>
        `;
    } else if (config.tipo === 'select') {
        let opciones = '';
        if (config.opciones) {
            opciones = config.opciones.map(op => `<option value="${op}">${op}</option>`).join('');
        }
        html = `
            <div class="campo-formulario">
                <label>${config.label}${labelRequerido}</label>
                <select name="${nombreCampo}"${required}>
                    <option value="">-- Seleccionar --</option>
                    ${opciones}
                </select>
            </div>
        `;
    } else if (config.tipo === 'file') {
        html = `
            <div class="campo-formulario">
                <label>${config.label}${labelRequerido}</label>
                <input type="file" name="${nombreCampo}" accept=".${config.acepta || 'pdf,png,jpg'}"${required}>
                <small style="color: #666;">Formatos: ${config.acepta || 'PDF, PNG, JPG'}</small>
            </div>
        `;
    } else {
        html = `
            <div class="campo-formulario">
                <label>${config.label}${labelRequerido}</label>
                <input type="${config.tipo}" name="${nombreCampo}"${required} placeholder="${config.label}${placeholder}">
            </div>
        `;
    }
    
    return html;
}

/**
 * Cargar datos de documento existente
 */
function cargarDatosDocumento(idDocumento, tipoDocumentoId) {
    fetch(`../ajax/documento_obtener.php?id=${idDocumento}`)
        .then(res => res.json())
        .then(documento => {
            if (documento.id_documento) {
                document.getElementById('id_documento').value = documento.id_documento;
                document.getElementById('tipo_documento_id').value = documento.tipo_documento_id;
                
                // Llenar TODOS los campos del documento
                // Itera sobre todas las propiedades del objeto documento
                for (const [clave, valor] of Object.entries(documento)) {
                    const campo = document.querySelector(`[name="${clave}"]`);
                    if (campo) {
                        // Salta los campos que son IDs o valores especiales
                        if (clave !== 'id_documento' && clave !== 'tipo_documento_id' && clave !== 'estado_documento_id' && clave !== 'notas' && clave !== 'notas_adicionales') {
                            campo.value = valor || '';
                        }
                    }
                }
                // El estado se calcula automáticamente basado en la fecha de vencimiento
            }
        })
        .catch(error => console.error('Error cargando documento:', error));
}

/**
 * Cerrar modal de documento
 */
function cerrarModalDocumento() {
    document.getElementById('modalDocumento').style.display = 'none';
    documentoActual = null;
}

/**
 * Guardar documento (crear o actualizar)
 */
document.addEventListener('DOMContentLoaded', function() {
    const formDocumento = document.getElementById('formDocumento');
    if (formDocumento) {
        formDocumento.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('../ajax/documento_guardar.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                const mensaje = document.getElementById('mensajeDocumento');
                if (data.status === 'success') {
                    mensaje.innerHTML = '<p style="color:green">✓ ' + data.message + '</p>';
                    setTimeout(() => {
                        cerrarModalDocumento();
                        // Recargar tabla actual si existe
                        if (window.recargarTabla) {
                            window.recargarTabla();
                        }
                    }, 1500);
                } else {
                    mensaje.innerHTML = '<p style="color:red">✗ ' + (data.message || 'Error') + '</p>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('mensajeDocumento').innerHTML = '<p style="color:red">✗ Error de conexión</p>';
            });
        });
    }
});

/**
 * Cargar tabla de documentos por tipo - DISEÑO CRUD DATABASE
 */
function cargarTablaDocumentos(tipoDocumentoId, idTabla) {
    console.log(`Cargando documentos tipo ${tipoDocumentoId}...`);
    
    fetch(`../ajax/documento_listar.php?tipo=${tipoDocumentoId}`)
        .then(res => res.json())
        .then(documentos => {
            console.log('Datos recibidos:', documentos);
            
            const tabla = document.getElementById(idTabla);
            if (!tabla) {
                console.error(`Tabla ${idTabla} no encontrada`);
                return;
            }
            
            tabla.innerHTML = '';
            
            if (!documentos || documentos.length === 0) {
                tabla.innerHTML = '<tr><td colspan="10" style="text-align:center;padding:20px;color:#999;">No hay documentos registrados</td></tr>';
                return;
            }

            // Renderizar filas
            documentos.forEach((doc, index) => {
                const fila = document.createElement('tr');
                const esParImpar = index % 2 === 0 ? '' : 'style="background-color:#f5f5f5;"';
                
                // Obtener valores principales
                const id = doc.id_documento || '-';
                const col1 = doc.numero || doc.nombre_titulo || doc.numero_poder || doc.numero_acta || '-';
                const col2 = doc.pais_emisor || doc.pais_destino || doc.fecha_nacimiento || doc.institucion || '-';
                const col3 = doc.fecha_vencimiento || doc.fecha_expedicion || doc.fecha_otorgamiento || '-';
                const col4 = doc.ubicacion_original || doc.categoria || doc.tipo_acta || '-';
                const col5 = doc.estado_nombre || 'Vigente';
                
                fila.innerHTML = `
                    <td ${esParImpar} style="padding:12px; border-bottom:1px solid #ddd;"><strong>${id}</strong></td>
                    <td ${esParImpar} style="padding:12px; border-bottom:1px solid #ddd;">${col1}</td>
                    <td ${esParImpar} style="padding:12px; border-bottom:1px solid #ddd;">${col2}</td>
                    <td ${esParImpar} style="padding:12px; border-bottom:1px solid #ddd;">${col3}</td>
                    <td ${esParImpar} style="padding:12px; border-bottom:1px solid #ddd;">${col4}</td>
                    <td ${esParImpar} style="padding:12px; border-bottom:1px solid #ddd;">${col5}</td>
                    <td ${esParImpar} style="padding:12px; border-bottom:1px solid #ddd; text-align:right; vertical-align:middle; display:flex; gap:5px; justify-content:flex-end; align-items:center;">
                        <button class="btn-editar-pequeño" onclick="abrirModalDocumento(${tipoDocumentoId}, ${doc.id_documento})">✏️</button>
                        <button class="btn-borrar-pequeño" onclick="eliminarDocumento(${doc.id_documento})">🗑️</button>
                    </td>
                `;
                
                tabla.appendChild(fila);
            });
        })
        .catch(error => {
            console.error('Error cargando documentos:', error);
            const tabla = document.getElementById(idTabla);
            if (tabla) {
                tabla.innerHTML = '<tr><td colspan="10" style="text-align:center;padding:20px;color:red;">Error al cargar documentos</td></tr>';
            }
        });
}

/**
 * Eliminar documento
 */
function eliminarDocumento(idDocumento) {
    if (!confirm('¿Estás seguro de que deseas eliminar este documento?')) {
        return;
    }
    
    fetch(`../ajax/documento_borrar.php?id=${idDocumento}`)
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                alert('✓ Documento eliminado correctamente');
                if (window.recargarTabla) {
                    window.recargarTabla();
                }
            } else {
                alert('✗ Error: ' + (data.message || 'No se pudo eliminar'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('✗ Error de conexión');
        });
}

/**
 * Abrir modal de un tipo de documento
 */
function abrirTipoDocumento(tipoDocumentoId) {
    const tipo = tiposDocumento.find(t => t.id_tipo == tipoDocumentoId);
    if (!tipo) return;
    
    // Remover clase seleccionado de todos los botones
    const botones = document.querySelectorAll('.boton-tipo-documento');
    botones.forEach(boton => boton.classList.remove('seleccionado'));
    
    // Añadir clase seleccionado al botón clickeado
    const btnActual = document.querySelector(`.tipo-pasaporte[onclick*="${tipoDocumentoId}"], 
                                              .tipo-cedula[onclick*="${tipoDocumentoId}"],
                                              .tipo-licencia[onclick*="${tipoDocumentoId}"],
                                              .tipo-visa[onclick*="${tipoDocumentoId}"],
                                              .tipo-titulos[onclick*="${tipoDocumentoId}"],
                                              .tipo-actas[onclick*="${tipoDocumentoId}"],
                                              .tipo-poderes[onclick*="${tipoDocumentoId}"]`);
    
    // Mejor forma: buscar el botón por su index
    const botonesTodos = document.querySelectorAll('.boton-tipo-documento');
    botonesTodos.forEach((btn, index) => {
        if (index === tipoDocumentoId - 1) {
            btn.classList.add('seleccionado');
        }
    });
    
    const modal = document.getElementById(`modal_${tipoDocumentoId}`);
    if (modal) {
        modal.style.display = 'flex';
        const tablaId = `tabla_${tipoDocumentoId}`;
        
        // Guardar función para recargar tabla
        window.recargarTabla = () => {
            console.log(`Recargando tabla ${tablaId}`);
            cargarTablaDocumentos(tipoDocumentoId, tablaId);
        };
        
        // Cargar tabla inmediatamente
        cargarTablaDocumentos(tipoDocumentoId, tablaId);
    }
}

/**
 * Cerrar modal de tipo documento
 */
function cerrarTipoDocumento(tipoDocumentoId) {
    const modal = document.getElementById(`modal_${tipoDocumentoId}`);
    if (modal) {
        modal.style.display = 'none';
    }
    
    // Remover clase seleccionado al cerrar
    const botonesTodos = document.querySelectorAll('.boton-tipo-documento');
    botonesTodos.forEach(boton => boton.classList.remove('seleccionado'));
}

/**
 * Cerrar modal al hacer clic fuera
 */
document.addEventListener('click', function(event) {
    const modales = document.querySelectorAll('.ventana-modal');
    modales.forEach(modal => {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });
});

// Inicializar cuando cargue la página
window.addEventListener('load', inicializarDocumentos);
