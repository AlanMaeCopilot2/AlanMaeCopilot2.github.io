<?php
/**
 * Configuración de campos por tipo de documento
 * Define qué campos tiene cada tipo y sus características
 */

return [
    1 => [ // Pasaporte
        'nombre' => 'Pasaporte',
        'icono' => '🛂',
        'campos' => [
            'numero' => ['tipo' => 'text', 'label' => 'Número de Pasaporte', 'requerido' => true],
            'pais_emisor' => ['tipo' => 'text', 'label' => 'País Emisor', 'requerido' => true],
            'fecha_emision' => ['tipo' => 'date', 'label' => 'Fecha de Emisión', 'requerido' => false],
            'fecha_vencimiento' => ['tipo' => 'date', 'label' => 'Fecha de Vencimiento', 'requerido' => true],
            'ubicacion_original' => ['tipo' => 'text', 'label' => 'Ubicación del Original', 'requerido' => false],
            'url_gestion' => ['tipo' => 'url', 'label' => 'URL de Gestión', 'requerido' => false],
            'notas' => ['tipo' => 'textarea', 'label' => 'Notas', 'requerido' => false],
        ]
    ],
    
    2 => [ // Cédula de Identidad
        'nombre' => 'Cédula de Identidad',
        'icono' => '🆔',
        'campos' => [
            'numero' => ['tipo' => 'text', 'label' => 'Número de Cédula', 'requerido' => true],
            'fecha_nacimiento' => ['tipo' => 'date', 'label' => 'Fecha de Nacimiento', 'requerido' => true],
            'pais_emisor' => ['tipo' => 'text', 'label' => 'País Emisor', 'requerido' => true],
            'fecha_vencimiento' => ['tipo' => 'date', 'label' => 'Fecha de Vencimiento', 'requerido' => true],
            'ubicacion_original' => ['tipo' => 'text', 'label' => 'Ubicación del Original', 'requerido' => false],
            'notas' => ['tipo' => 'textarea', 'label' => 'Notas', 'requerido' => false],
        ]
    ],
    
    3 => [ // Licencia de Conducir
        'nombre' => 'Licencia de Conducir',
        'icono' => '🚗',
        'campos' => [
            'numero' => ['tipo' => 'text', 'label' => 'Número de Licencia', 'requerido' => true],
            'pais_emisor' => ['tipo' => 'text', 'label' => 'País Emisor', 'requerido' => true],
            'fecha_emision' => ['tipo' => 'date', 'label' => 'Fecha de Emisión', 'requerido' => false],
            'fecha_vencimiento' => ['tipo' => 'date', 'label' => 'Fecha de Vencimiento', 'requerido' => true],
            'categoria' => ['tipo' => 'text', 'label' => 'Categoría (A, B, C, etc)', 'requerido' => false],
            'restricciones' => ['tipo' => 'text', 'label' => 'Restricciones', 'requerido' => false],
            'ubicacion_original' => ['tipo' => 'text', 'label' => 'Ubicación del Original', 'requerido' => false],
            'notas' => ['tipo' => 'textarea', 'label' => 'Notas', 'requerido' => false],
        ]
    ],
    
    4 => [ // Visa
        'nombre' => 'Visa',
        'icono' => '✈️',
        'campos' => [
            'numero' => ['tipo' => 'text', 'label' => 'Número de Visa', 'requerido' => true],
            'tipo_visa' => ['tipo' => 'text', 'label' => 'Tipo de Visa', 'requerido' => true],
            'pais_destino' => ['tipo' => 'text', 'label' => 'País Destino', 'requerido' => true],
            'numero_entradas' => ['tipo' => 'number', 'label' => 'Número de Entradas', 'requerido' => false],
            'fecha_emision' => ['tipo' => 'date', 'label' => 'Fecha de Emisión', 'requerido' => false],
            'fecha_vencimiento' => ['tipo' => 'date', 'label' => 'Fecha de Vencimiento', 'requerido' => true],
            'url_gestion' => ['tipo' => 'url', 'label' => 'URL de Gestión', 'requerido' => false],
            'notas' => ['tipo' => 'textarea', 'label' => 'Notas', 'requerido' => false],
        ]
    ],
    
    5 => [ // Títulos y Diplomas
        'nombre' => 'Títulos y Diplomas',
        'icono' => '🎓',
        'campos' => [
            'nombre_titulo' => ['tipo' => 'text', 'label' => 'Nombre del Título', 'requerido' => true],
            'institucion' => ['tipo' => 'text', 'label' => 'Institución', 'requerido' => true],
            'numero_registro' => ['tipo' => 'text', 'label' => 'Número de Registro/Folio', 'requerido' => false],
            'fecha_expedicion' => ['tipo' => 'date', 'label' => 'Fecha de Expedición', 'requerido' => false],
            'archivo' => ['tipo' => 'file', 'label' => 'Archivo (PDF/PNG)', 'requerido' => false, 'acepta' => 'pdf,png,jpg'],
            'ubicacion_original' => ['tipo' => 'text', 'label' => 'Ubicación del Original', 'requerido' => false],
            'notas' => ['tipo' => 'textarea', 'label' => 'Notas', 'requerido' => false],
        ]
    ],
    
    6 => [ // Actas
        'nombre' => 'Actas Civiles',
        'icono' => '📋',
        'campos' => [
            'tipo_acta' => ['tipo' => 'select', 'label' => 'Tipo de Acta', 'opciones' => ['Nacimiento', 'Matrimonio', 'Defunción'], 'requerido' => true],
            'numero_acta' => ['tipo' => 'text', 'label' => 'Número de Acta', 'requerido' => true],
            'libro' => ['tipo' => 'text', 'label' => 'Libro', 'requerido' => false],
            'tomo' => ['tipo' => 'text', 'label' => 'Tomo', 'requerido' => false],
            'folio' => ['tipo' => 'text', 'label' => 'Folio', 'requerido' => false],
            'fecha_expedicion' => ['tipo' => 'date', 'label' => 'Fecha de Expedición', 'requerido' => false],
            'archivo' => ['tipo' => 'file', 'label' => 'Archivo (PDF/PNG)', 'requerido' => false, 'acepta' => 'pdf,png,jpg'],
            'ubicacion_original' => ['tipo' => 'text', 'label' => 'Ubicación del Original', 'requerido' => false],
            'notas' => ['tipo' => 'textarea', 'label' => 'Notas', 'requerido' => false],
        ]
    ],
    
    7 => [ // Poderes Legales
        'nombre' => 'Poderes Legales',
        'icono' => '⚖️',
        'campos' => [
            'numero_poder' => ['tipo' => 'text', 'label' => 'Número de Poder', 'requerido' => true],
            'nombre_apoderado' => ['tipo' => 'text', 'label' => 'Nombre del Apoderado', 'requerido' => true],
            'alcance_poder' => ['tipo' => 'textarea', 'label' => 'Alcance del Poder', 'requerido' => true],
            'notaria' => ['tipo' => 'text', 'label' => 'Notaría', 'requerido' => false],
            'fecha_otorgamiento' => ['tipo' => 'date', 'label' => 'Fecha de Otorgamiento', 'requerido' => false],
            'fecha_vencimiento' => ['tipo' => 'date', 'label' => 'Fecha de Vencimiento/Revocación', 'requerido' => false],
            'ubicacion_original' => ['tipo' => 'text', 'label' => 'Ubicación del Original', 'requerido' => false],
            'notas' => ['tipo' => 'textarea', 'label' => 'Notas', 'requerido' => false],
        ]
    ],
];
?>
