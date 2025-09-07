<?php
/**
 * Validator.php - Validador de Usuarios Simple
 * 
 * Valida nombre, email y teléfono según criterios de aceptación
 * Implementado con TDD y Pair Programming
 */

class Validator {
    
    /**
     * Validar nombre de usuario
     * Criterio: No vacío, mínimo 2 caracteres, solo letras
     */
    public function validateName($name) {
        $name = trim($name);
        
        if (empty($name)) {
            return ['valid' => false, 'message' => 'Nombre no puede estar vacío'];
        }
        
        if (strlen($name) < 2) {
            return ['valid' => false, 'message' => 'Nombre debe tener mínimo 2 caracteres'];
        }
        
        if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $name)) {
            return ['valid' => false, 'message' => 'Nombre solo puede contener letras'];
        }
        
        return ['valid' => true, 'message' => 'Nombre válido'];
    }
    
    /**
     * Validar email
     * Criterio: Debe tener @ y . válidos
     */
    public function validateEmail($email) {
        $email = trim($email);
        
        if (empty($email)) {
            return ['valid' => false, 'message' => 'Email no puede estar vacío'];
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['valid' => false, 'message' => 'Email debe tener @ y . válidos'];
        }
        
        return ['valid' => true, 'message' => 'Email válido'];
    }
    
    /**
     * Validar teléfono
     * Criterio: Prefijo internacional +XX XXXXXXXXX
     */
    public function validatePhone($phone) {
        $phone = trim($phone);
        
        if (empty($phone)) {
            return ['valid' => false, 'message' => 'Teléfono no puede estar vacío'];
        }
        
        if (!preg_match('/^\+\d{1,3}\s\d{8,10}$/', $phone)) {
            return ['valid' => false, 'message' => 'Teléfono debe ser +XX XXXXXXXXX'];
        }
        
        return ['valid' => true, 'message' => 'Teléfono válido'];
    }
    
    /**
     * Validar usuario completo
     * Combina todas las validaciones
     */
    public function validateUser($name, $email, $phone) {
        $nameResult = $this->validateName($name);
        $emailResult = $this->validateEmail($email);
        $phoneResult = $this->validatePhone($phone);
        
        $valid = $nameResult['valid'] && $emailResult['valid'] && $phoneResult['valid'];
        
        return [
            'valid' => $valid,
            'name' => $nameResult,
            'email' => $emailResult,
            'phone' => $phoneResult
        ];
    }
}
?>