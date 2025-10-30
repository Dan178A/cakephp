<?php
class RegistroController extends AppController {
    
    public $uses = array('Registro');
    
    public function index() {
        $this->layout = 'registro';
        
        if ($this->request->is('post')) {
            // Limpiar datos innecesarios
            unset($this->request->data['Registro']['acepta_terminos']);
            
            $this->Registro->create();
            if ($this->Registro->save($this->request->data)) {
                $this->Flash->success('¡Registro guardado exitosamente! Bienvenido al sistema DonAcción.');
                $this->redirect(array('action' => 'listar'));
            } else {
                // Mostrar errores de validación específicos
                $errors = $this->Registro->validationErrors;
                $errorMessages = array();
                foreach ($errors as $field => $messages) {
                    foreach ($messages as $message) {
                        $errorMessages[] = $message;
                    }
                }
                $this->Flash->error('Error al guardar: ' . implode(', ', $errorMessages));
            }
        }
    }
    
    public function listar() {
        $this->layout = 'registro';
        $registros = $this->Registro->find('all', array(
            'order' => array('Registro.id' => 'DESC')
        ));
        $this->set('registros', $registros);
    }
}