<?php
/**
 * Controlador de Donaciones - DonAcción
 * 
 * Este controlador maneja todas las acciones relacionadas con el sistema de donaciones.
 * Actúa como intermediario entre las vistas (formularios) y el modelo (base de datos).
 * 
 * Acciones disponibles:
 * - index: Formulario para registrar nuevas donaciones
 * - listar: Ver todas las donaciones registradas con estadísticas
 * - ver: Ver detalles completos de una donación específica
 * 
 * Layout utilizado: donaciones.ctp
 * 
 * @author Sistema DonAcción
 * @version 1.0
 */

App::uses('AppController', 'Controller');

class DonacionesController extends AppController 
{
    // Configuración básica del controlador
    public $name = 'Donaciones';
    public $uses = array('Donacion');
    public $layout = 'donaciones';

    /**
     * Página principal del sistema de donaciones
     * 
     * Muestra el formulario para registrar nuevas donaciones.
     * Cuando se envía el formulario, procesa y guarda la donación en la base de datos.
     * 
     * Funcionalidades:
     * - Mostrar formulario de donación
     * - Procesar datos enviados por POST
     * - Validar información de la donación
     * - Guardar en base de datos
     * - Mostrar estadísticas básicas
     * 
     * URL: /donaciones
     */
    public function index() 
    {
        // Si el usuario envió el formulario (método POST)
        if ($this->request->is('post')) {
            
            // Preparar el modelo para una nueva donación
            $this->Donacion->create();
            
            // Intentar guardar los datos en la base de datos
            if ($this->Donacion->save($this->request->data)) {
                // Éxito: mostrar mensaje positivo y recargar la página
                $this->Flash->success('¡Donación registrada exitosamente! Gracias por tu aporte.');
                return $this->redirect(array('action' => 'index'));
            } else {
                // Error: mostrar mensaje de error para que el usuario revise los datos
                $this->Flash->error('Error al registrar la donación. Por favor, revisa los datos ingresados.');
            }
        }
        
        // Obtener estadísticas para mostrar en la página (opcional)
        $estadisticas = $this->Donacion->getEstadisticas();
        $this->set('estadisticas', $estadisticas);
    }

    /**
     * Listado completo de donaciones registradas
     * 
     * Muestra una tabla con todas las donaciones del sistema, junto con
     * estadísticas generales y opciones para ver detalles de cada donación.
     * 
     * Funcionalidades:
     * - Mostrar todas las donaciones ordenadas por fecha
     * - Calcular y mostrar estadísticas del sistema
     * - Proporcionar enlaces para ver detalles
     * - Manejar casos cuando no hay donaciones
     * 
     * URL: /donaciones/listar
     */
    public function listar() 
    {
        // Obtener todas las donaciones ordenadas por fecha más reciente primero
        $donaciones = $this->Donacion->find('all', array(
            'order' => array('fecha_donacion DESC', 'fecha_registro DESC')
        ));
        
        // Calcular estadísticas para mostrar en el dashboard
        $estadisticas = $this->Donacion->getEstadisticas();
        
        // Validar que las variables tengan valores por defecto si están vacías
        if (empty($donaciones)) {
            $donaciones = array();
        }
        
        if (empty($estadisticas)) {
            $estadisticas = array(
                'total_donaciones' => 0,
                'total_recaudado' => 0,
                'por_tipo' => array()
            );
        }
        
        // Enviar los datos a la vista
        $this->set(compact('donaciones', 'estadisticas'));
    }

    /**
     * Ver detalles completos de una donación específica
     * 
     * Muestra toda la información detallada de una donación individual,
     * incluyendo datos del donante, monto, motivo y fechas.
     * 
     * Funcionalidades:
     * - Buscar donación por ID
     * - Mostrar información completa
     * - Manejar casos de donación no encontrada
     * - Proporcionar navegación de regreso
     * 
     * @param int $id ID único de la donación a mostrar
     * 
     * URL: /donaciones/ver/[ID]
     */
    public function ver($id = null) 
    {
        // Validar que se proporcionó un ID
        if (!$id) {
            $this->Flash->error('Donación no encontrada.');
            return $this->redirect(array('action' => 'listar'));
        }
        
        // Buscar la donación en la base de datos
        $donacion = $this->Donacion->findById($id);
        
        // Validar que la donación existe
        if (!$donacion) {
            $this->Flash->error('Donación no encontrada.');
            return $this->redirect(array('action' => 'listar'));
        }
        
        // Enviar los datos de la donación a la vista
        $this->set('donacion', $donacion);
    }
}