<?php
/**
 * ValidatorTest2.php - Pruebas TDD para Validator (versión extendida)
 * 
 * Incluye pruebas originales + mejoras adicionales
 */

require_once 'src/Validator.php';

class ValidatorTest2 {
    private $validator;
    
    public function __construct() {
        $this->validator = new Validator();
        echo "🧪 INICIANDO PRUEBAS TDD - VALIDADOR DE USUARIOS (v2)\n";
        echo "=====================================================\n\n";
    }
    
    /**
     * PRUEBAS DE NOMBRE
     */
    public function testNombre() {
        echo "📝 PROBANDO VALIDACIÓN DE NOMBRES:\n";
        
        // ✅ Caso válido
        $result = $this->validator->validateName("Juan Pérez");
        $this->assert($result['valid'], "Nombre válido debe pasar");
        echo "✅ 'Juan Pérez' → Válido\n";
        
        // ❌ Nombre vacío
        $result = $this->validator->validateName("");
        $this->assert(!$result['valid'], "Nombre vacío debe fallar");
        echo "❌ '' → {$result['message']}\n";
        
        // ❌ Muy corto
        $result = $this->validator->validateName("A");
        $this->assert(!$result['valid'], "Nombre corto debe fallar");
        echo "❌ 'A' → {$result['message']}\n";
    }
    
    /**
     * PRUEBAS DE EMAIL
     */
    public function testEmail() {
        echo "\n📧 PROBANDO VALIDACIÓN DE EMAILS:\n";
        
        // ✅ Caso válido
        $result = $this->validator->validateEmail("user@domain.com");
        $this->assert($result['valid'], "Email válido debe pasar");
        echo "✅ 'user@domain.com' → Válido\n";
        
        // ❌ Sin @
        $result = $this->validator->validateEmail("userdomain.com");
        $this->assert(!$result['valid'], "Email sin @ debe fallar");
        echo "❌ 'userdomain.com' → {$result['message']}\n";
        
        // ❌ Vacío
        $result = $this->validator->validateEmail("");
        $this->assert(!$result['valid'], "Email vacío debe fallar");
        echo "❌ '' → {$result['message']}\n";
    }
    
    /**
     * PRUEBAS DE TELÉFONO
     */
    public function testTelefono() {
        echo "\n📞 PROBANDO VALIDACIÓN DE TELÉFONOS:\n";
        
        // ✅ Caso válido
        $result = $this->validator->validatePhone("+51 987654321");
        $this->assert($result['valid'], "Teléfono válido debe pasar");
        echo "✅ '+51 987654321' → Válido\n";
        
        // ❌ Sin prefijo
        $result = $this->validator->validatePhone("987654321");
        $this->assert(!$result['valid'], "Sin prefijo debe fallar");
        echo "❌ '987654321' → {$result['message']}\n";
        
        // ❌ Formato incorrecto
        $result = $this->validator->validatePhone("+51123");
        $this->assert(!$result['valid'], "Formato malo debe fallar");
        echo "❌ '+51123' → {$result['message']}\n";
    }
    
    /**
     * PRUEBA INTEGRAL - USUARIO COMPLETO
     */
    public function testUsuarioCompleto() {
        echo "\n👤 PROBANDO USUARIO COMPLETO:\n";
        
        // ✅ Usuario válido
        $result = $this->validator->validateUser("Ana García", "ana@email.com", "+51 987654321");
        $this->assert($result['valid'], "Usuario válido debe pasar");
        echo "✅ Usuario completo válido\n";
        
        // ❌ Usuario con errores
        $result = $this->validator->validateUser("", "email-malo", "123");
        $this->assert(!$result['valid'], "Usuario inválido debe fallar");
        echo "❌ Usuario con errores detectados\n";
    }

    /**
     * PRUEBA EXTRA: EMAILS ESPECIALES
     */
    public function testEmailEspecial() {
        echo "\n📧 PROBANDO EMAILS ESPECIALES:\n";

        // ✅ Subdominio válido
        $result = $this->validator->validateEmail("user@mail.empresa.com");
        $this->assert($result['valid'], "Email con subdominio debe pasar");
        echo "✅ 'user@mail.empresa.com' → Válido\n";

        // ❌ Email con espacios
        $result = $this->validator->validateEmail("user @mail.com");
        $this->assert(!$result['valid'], "Email con espacio debe fallar");
        echo "❌ 'user @mail.com' → {$result['message']}\n";
    }

    /**
     * PRUEBA EXTRA: TELÉFONOS INTERNACIONALES
     */
    public function testTelefonoInternacional() {
        echo "\n🌍 PROBANDO TELÉFONOS INTERNACIONALES:\n";

        // ✅ Teléfono de México
        $result = $this->validator->validatePhone("+52 5551234567");
        $this->assert($result['valid'], "Teléfono MX válido debe pasar");
        echo "✅ '+52 5551234567' → Válido\n";

        // ❌ Número demasiado largo
        $result = $this->validator->validatePhone("+51 123456789012345");
        $this->assert(!$result['valid'], "Teléfono demasiado largo debe fallar");
        echo "❌ '+51 123456789012345' → {$result['message']}\n";
    }
    
    /**
     * Método auxiliar para assertions
     */
    private function assert($condition, $message) {
        if (!$condition) {
            throw new Exception("FALLO: $message");
        }
    }
    
    /**
     * Ejecutar todas las pruebas
     */
    public function ejecutarTodas() {
        try {
            $this->testNombre();
            $this->testEmail();
            $this->testTelefono();
            $this->testUsuarioCompleto();
            $this->testEmailEspecial();
            $this->testTelefonoInternacional();
            
            echo "\n🎉 TODAS LAS PRUEBAS PASARON!\n";
            echo "📊 TDD implementado correctamente (v2)\n";
            echo "👥 Pair Programming evidenciado en commits\n";
            
        } catch (Exception $e) {
            echo "\n❌ ERROR: " . $e->getMessage() . "\n";
        }
    }
}

// Ejecutar pruebas si se llama directamente
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    $test = new ValidatorTest2();
    $test->ejecutarTodas();
}
?>
