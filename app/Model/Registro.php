<?php
App::uses('AppModel', 'Model');

class Registro extends AppModel {
    
    public $useTable = 'registro';
    
    // Solo validaciones críticas del servidor
    public $validate = array(
        'email' => array(
            'unique' => array(
                'rule' => 'isUnique',
                'message' => 'Este email ya está registrado'
            )
        )
    );
    
    // Encriptar contraseña antes de guardar
    public function beforeSave($options = array()) {
        if (isset($this->data[$this->alias]['password'])) {
            $this->data[$this->alias]['password'] = hash('sha256', $this->data[$this->alias]['password']);
        }
        return true;
    }
}