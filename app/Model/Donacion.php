<?php
/**
 * Modelo de Donaciones - DonAcción
 * 
 * Este modelo gestiona toda la lógica relacionada con las donaciones en el sistema.
 * Maneja tres tipos de donaciones: monetarias, en especie y de tiempo.
 * 
 * Funcionalidades principales:
 * - Validación de datos de donaciones
 * - Cálculo de estadísticas del sistema
 * - Búsqueda y filtrado de donaciones
 * - Formateo de datos antes de guardar
 * 
 * Base de datos: db_registro_donaciones
 * Tabla: donaciones
 * 
 * @author Sistema DonAcción
 * @version 1.0
 */

App::uses('AppModel', 'Model');

class Donacion extends AppModel 
{
    // Configuración básica del modelo
    public $name = 'Donacion';
    public $useTable = 'donaciones';
    public $useDbConfig = 'donaciones';

    /**
     * Reglas de validación del servidor
     * 
     * Estas son validaciones básicas de respaldo. La validación principal
     * se realiza en el frontend con JavaScript para mejor experiencia de usuario.
     */
    public $validate = array(
        'donante_nombre' => array(
            'notempty' => array(
                'rule' => 'notBlank',
                'message' => 'El nombre del donante es requerido.'
            )
        ),
        'tipo_donacion' => array(
            'inlist' => array(
                'rule' => array('inList', array('monetaria', 'especie', 'tiempo')),
                'message' => 'Tipo de donación inválido.'
            )
        ),
        'monto' => array(
            'numeric' => array(
                'rule' => 'numeric',
                'message' => 'El monto debe ser un número válido.'
            )
        ),
        'motivo_proposito' => array(
            'notempty' => array(
                'rule' => 'notBlank',
                'message' => 'El motivo o propósito es requerido.'
            )
        )
    );

    /**
     * Procesamiento antes de guardar en base de datos
     * 
     * Aquí hacemos ajustes automáticos a los datos:
     * - Si es donación anónima, limpiamos el email
     * - Formateamos el monto con 2 decimales
     * 
     * @param array $options Opciones de guardado
     * @return boolean True para continuar guardando
     */
    public function beforeSave($options = array()) 
    {
        // Si es donación anónima, no guardamos el email por privacidad
        if (!empty($this->data['Donacion']['es_anonima'])) {
            $this->data['Donacion']['donante_email'] = null;
        }
        
        // Formatear el monto para asegurar consistencia en la base de datos
        if (!empty($this->data['Donacion']['monto'])) {
            $this->data['Donacion']['monto'] = number_format($this->data['Donacion']['monto'], 2, '.', '');
        }
        
        return parent::beforeSave($options);
    }

    /**
     * Obtener estadísticas generales del sistema de donaciones
     * 
     * Calcula métricas importantes para mostrar en el dashboard:
     * - Número total de donaciones registradas
     * - Monto total recaudado (solo donaciones monetarias)
     * - Distribución por tipo de donación
     * 
     * @return array Arreglo con las estadísticas calculadas
     */
    public function getEstadisticas() 
    {
        $estadisticas = array();
        
        // Contar todas las donaciones sin importar el tipo
        $estadisticas['total_donaciones'] = $this->find('count');
        
        // Calcular el monto total recaudado (solo donaciones monetarias)
        $totalMonetario = $this->find('first', array(
            'fields' => array('SUM(monto) as total'),
            'conditions' => array('tipo_donacion' => 'monetaria')
        ));
        $estadisticas['total_recaudado'] = !empty($totalMonetario[0]['total']) ? $totalMonetario[0]['total'] : 0;
        
        // Obtener distribución por tipo de donación
        $tiposCount = $this->find('all', array(
            'fields' => array('tipo_donacion', 'COUNT(*) as cantidad'),
            'group' => array('tipo_donacion')
        ));
        $estadisticas['por_tipo'] = $tiposCount;
        
        return $estadisticas;
    }

    /**
     * Buscar donaciones aplicando filtros específicos
     * 
     * Permite filtrar donaciones por:
     * - Rango de fechas (desde/hasta)
     * - Tipo de donación
     * - Nombre del donante
     * 
     * @param array $filtros Criterios de búsqueda
     * @return array Lista de donaciones que coinciden con los filtros
     */
    public function buscarDonaciones($filtros = array()) 
    {
        $conditions = array();
        
        // Filtro por fecha de inicio
        if (!empty($filtros['fecha_desde'])) {
            $conditions['fecha_donacion >='] = $filtros['fecha_desde'];
        }
        
        // Filtro por fecha final
        if (!empty($filtros['fecha_hasta'])) {
            $conditions['fecha_donacion <='] = $filtros['fecha_hasta'];
        }
        
        // Filtro por tipo de donación
        if (!empty($filtros['tipo_donacion'])) {
            $conditions['tipo_donacion'] = $filtros['tipo_donacion'];
        }
        
        // Búsqueda por nombre del donante (búsqueda parcial)
        if (!empty($filtros['donante_nombre'])) {
            $conditions['donante_nombre LIKE'] = '%' . $filtros['donante_nombre'] . '%';
        }
        
        // Ejecutar búsqueda ordenada por fecha más reciente primero
        return $this->find('all', array(
            'conditions' => $conditions,
            'order' => array('fecha_donacion DESC', 'fecha_registro DESC')
        ));
    }
}