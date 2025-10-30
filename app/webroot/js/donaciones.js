/**
 * JavaScript para el Sistema de Donaciones - DonAcción
 * 
 * Este archivo maneja toda la funcionalidad del lado del cliente para el módulo de donaciones.
 * Incluye validación de formularios, interacciones dinámicas y mejoras de experiencia de usuario.
 * 
 * Funcionalidades principales:
 * - Validación en tiempo real del formulario de donaciones
 * - Cambio automático de unidades según tipo de donación
 * - Manejo de donaciones anónimas
 * - Integración con Bootstrap para estilos
 * 
 * Dependencias:
 * - jQuery 3.6.0
 * - jQuery Validate Plugin
 * - Bootstrap 5.3.2
 * 
 * @author Sistema DonAcción
 * @version 1.0
 */

$(document).ready(function() {
    
    // Inicializar validación del formulario de donaciones
    inicializarValidacionDonaciones();
    
    // Configurar lógica de donaciones anónimas
    configurarDonacionAnonima();
    
    // Configurar cambio de unidades por tipo de donación
    configurarCambioUnidades();
});

/**
 * Configurar validación completa del formulario de donaciones
 * 
 * Define todas las reglas de validación para el formulario principal de donaciones.
 * Utiliza jQuery Validate para proporcionar retroalimentación inmediata al usuario.
 */
function inicializarValidacionDonaciones() {
    $('#formularioDonacion').validate({
        
        // Reglas de validación para cada campo
        rules: {
            'data[Donacion][donante_nombre]': {
                required: true,
                minlength: 2,
                maxlength: 100
            },
            'data[Donacion][donante_email]': {
                email: true,
                maxlength: 150
            },
            'data[Donacion][tipo_donacion]': {
                required: true
            },
            'data[Donacion][monto]': {
                required: true,
                number: true,
                min: 0.01,
                max: 999999.99
            },
            'data[Donacion][motivo_proposito]': {
                required: true,
                minlength: 10,
                maxlength: 1000
            },
            'data[Donacion][fecha_donacion]': {
                required: true,
                date: true
            }
        },
        
        // Mensajes de error personalizados en español
        messages: {
            'data[Donacion][donante_nombre]': {
                required: "El nombre del donante es obligatorio",
                minlength: "El nombre debe tener al menos 2 caracteres",
                maxlength: "El nombre no puede exceder 100 caracteres"
            },
            'data[Donacion][donante_email]': {
                email: "Por favor ingrese un email válido",
                maxlength: "El email no puede exceder 150 caracteres"
            },
            'data[Donacion][tipo_donacion]': {
                required: "Debe seleccionar un tipo de donación"
            },
            'data[Donacion][monto]': {
                required: "El monto es obligatorio",
                number: "Debe ser un número válido",
                min: "El monto debe ser mayor a 0",
                max: "El monto no puede exceder $999,999.99"
            },
            'data[Donacion][motivo_proposito]': {
                required: "El motivo o propósito es obligatorio",
                minlength: "Por favor describa con más detalle (mínimo 10 caracteres)",
                maxlength: "El motivo no puede exceder 1000 caracteres"
            },
            'data[Donacion][fecha_donacion]': {
                required: "La fecha de donación es obligatoria",
                date: "Por favor ingrese una fecha válida"
            }
        },
        
        // Configuración de estilos Bootstrap
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        validClass: 'is-valid',
        
        // Agregar clases de Bootstrap cuando hay errores
        highlight: function(element, errorClass, validClass) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },
        
        // Agregar clases de Bootstrap cuando está correcto
        unhighlight: function(element, errorClass, validClass) {
            $(element).addClass('is-valid').removeClass('is-invalid');
        },
        
        // Posicionar mensajes de error correctamente
        errorPlacement: function(error, element) {
            var errorDiv = element.siblings('.invalid-feedback');
            if (errorDiv.length === 0) {
                error.insertAfter(element);
            } else {
                errorDiv.text(error.text());
            }
        }
    });
}

/**
 * Configurar funcionalidad de donaciones anónimas
 * 
 * Cuando el usuario marca la casilla de donación anónima:
 * - Limpia el campo de email
 * - Remueve la validación obligatoria del email
 * - Restaura la validación cuando se desmarca
 */
function configurarDonacionAnonima() {
    $('#DonacionEsAnonima').change(function() {
        var emailField = $('#DonacionDonantEmail');
        
        if ($(this).is(':checked')) {
            // Donación anónima: limpiar email y quitar validación
            emailField.val('').removeClass('is-invalid is-valid');
            emailField.rules('remove', 'required email');
        } else {
            // Donación normal: restaurar validación de email
            emailField.rules('add', {
                email: true,
                messages: {
                    email: "Por favor ingrese un email válido"
                }
            });
        }
    });
}

/**
 * Configurar cambio automático de unidades monetarias
 * 
 * Cambia la etiqueta de la unidad según el tipo de donación seleccionado:
 * - Monetaria: USD (dólares americanos)
 * - En Especie: Valor (valor estimado en dinero)
 * - Tiempo: Horas (cantidad de horas de voluntariado)
 */
function configurarCambioUnidades() {
    $('#DonacionTipoDonacion').change(function() {
        const tipoSeleccionado = $(this).val();
        const etiquetaMoneda = $('#monedaText');
        
        // Determinar la unidad apropiada según el tipo
        switch(tipoSeleccionado) {
            case 'monetaria':
                etiquetaMoneda.text('USD');
                break;
            case 'especie':
                etiquetaMoneda.text('Valor');
                break;
            case 'tiempo':
                etiquetaMoneda.text('Horas');
                break;
            default:
                etiquetaMoneda.text('USD');
        }
    });
}