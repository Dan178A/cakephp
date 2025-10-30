/**
 * JavaScript Principal - Sistema DonAcción
 * 
 * Este archivo contiene la funcionalidad principal del lado del cliente para
 * el sistema de gestión de donaciones. Maneja formularios generales, validaciones
 * comunes y utilidades compartidas en toda la aplicación.
 * 
 * Funcionalidades principales:
 * - Validación del formulario de registro de usuarios
 * - Utilidades globales para la interfaz de usuario
 * - Inicialización de componentes Bootstrap
 * - Manejo de eventos comunes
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
    
    // Inicializar componentes principales de la aplicación
    inicializarValidacionGeneral();
    inicializarComponentesBootstrap();
    configurarUtilidades();
    
    console.log('Sistema DonAcción - JavaScript principal cargado correctamente');
});

/**
 * Configurar validación para formularios generales del sistema
 * 
 * Esta función configura las reglas de validación para formularios de registro
 * y otros formularios generales que no sean específicos del módulo de donaciones.
 */
function inicializarValidacionGeneral() {
    
    // Validación para formularios de registro de usuarios
    $('#formularioRegistro, #miFormulario').validate({
        
        // Reglas de validación para campos básicos
        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 8
            },
            username: { 
                required: true,
                minlength: 10,
                maxlength: 20
            }
        },
        
        // Mensajes de error personalizados en español
        messages: {
            email: {
                required: "El campo email es obligatorio",
                email: "Por favor ingrese un email válido"
            },
            password: {
                required: "El campo password es obligatorio",
                minlength: "La contraseña debe tener al menos 8 caracteres"
            },
            username: {
                required: "El usuario es obligatorio",
                minlength: "Mínimo 10 caracteres",
                maxlength: "Máximo 20 caracteres"
            }
        },
        
        // Configuración de estilos con Bootstrap
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        validClass: 'is-valid',
        
        // Aplicar clases de Bootstrap para campos con errores
        highlight: function(element, errorClass, validClass) {
            $(element).addClass('is-invalid').removeClass('is-valid');
        },
        
        // Aplicar clases de Bootstrap para campos válidos
        unhighlight: function(element, errorClass, validClass) {
            $(element).addClass('is-valid').removeClass('is-invalid');
        },
        
        // Posicionamiento correcto de mensajes de error
        errorPlacement: function(error, element) {
            var existingError = element.siblings('.invalid-feedback');
            if (existingError.length === 0) {
                error.insertAfter(element);
            } else {
                existingError.text(error.text());
            }
        }
    });
}

/**
 * Inicializar componentes de Bootstrap
 * 
 * Configura y activa componentes de Bootstrap que requieren JavaScript,
 * como tooltips, popovers, modals, etc.
 */
function inicializarComponentesBootstrap() {
    
    // Activar todos los tooltips de la página
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Activar todos los popovers de la página
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
    
    // Configurar toasts para notificaciones
    var toastElList = [].slice.call(document.querySelectorAll('.toast'));
    toastElList.map(function (toastEl) {
        var toast = new bootstrap.Toast(toastEl);
        if (toastEl.classList.contains('show-on-load')) {
            toast.show();
        }
        return toast;
    });
}

/**
 * Configurar utilidades generales de la interfaz
 * 
 * Funciones de utilidad que mejoran la experiencia del usuario,
 * como animaciones suaves, manejo de carga, etc.
 */
function configurarUtilidades() {
    
    // Confirmar antes de eliminar elementos
    $('.btn-confirm-delete').on('click', function(e) {
        var confirmMessage = $(this).data('confirm') || '¿Está seguro de que desea eliminar este elemento?';
        if (!confirm(confirmMessage)) {
            e.preventDefault();
            return false;
        }
    });
    
    // Añadir clase de carga a botones de formulario
    $('form').on('submit', function() {
        var submitBtn = $(this).find('button[type="submit"], input[type="submit"]');
        submitBtn.prop('disabled', true);
        submitBtn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Procesando...');
    });
    
    // Formatear números automáticamente en campos numéricos
    $('.formato-numero').on('input', function() {
        var valor = $(this).val().replace(/[^\d.]/g, '');
        $(this).val(valor);
    });
    
    // Activar smooth scrolling para enlaces internos
    $('a[href^="#"]').on('click', function(e) {
        var target = $(this.hash);
        if (target.length) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: target.offset().top - 100
            }, 800);
        }
    });
}

/**
 * Mostrar notificación toast
 * 
 * Función de utilidad para mostrar notificaciones de tipo toast
 * desde cualquier parte de la aplicación.
 * 
 * @param {string} mensaje - El mensaje a mostrar
 * @param {string} tipo - Tipo de notificación: success, error, warning, info
 * @param {number} duracion - Duración en milisegundos (opcional)
 */
function mostrarNotificacion(mensaje, tipo = 'info', duracion = 5000) {
    
    // Crear el elemento toast dinámicamente
    var toastHtml = '<div class="toast align-items-center text-white bg-' + 
        (tipo === 'error' ? 'danger' : tipo) + ' border-0" role="alert">' +
        '<div class="d-flex">' +
        '<div class="toast-body">' + mensaje + '</div>' +
        '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
        '</div></div>';
    
    // Agregar al contenedor de toasts o crear uno si no existe
    var toastContainer = $('.toast-container');
    if (toastContainer.length === 0) {
        $('body').append('<div class="toast-container position-fixed top-0 end-0 p-3"></div>');
        toastContainer = $('.toast-container');
    }
    
    var toastElement = $(toastHtml);
    toastContainer.append(toastElement);
    
    // Mostrar el toast
    var toast = new bootstrap.Toast(toastElement[0], {
        delay: duracion
    });
    toast.show();
    
    // Remover el elemento del DOM cuando se oculte
    toastElement.on('hidden.bs.toast', function() {
        $(this).remove();
    });
}