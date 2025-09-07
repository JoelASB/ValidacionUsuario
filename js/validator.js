// Validadores
function validateName(name) {
    name = name.trim();
    if (!name) return { valid: false, message: 'Nombre vacío' };
    if (name.length < 2) return { valid: false, message: 'Mínimo 2 caracteres' };
    if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(name)) return { valid: false, message: 'Solo letras' };
    return { valid: true, message: '✅ Válido' };
}

function validateEmail(email) {
    email = email.trim();
    if (!email) return { valid: false, message: 'Email vacío' };
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return { valid: false, message: 'Formato inválido' };
    return { valid: true, message: '✅ Válido' };
}

function validatePhone(phone) {
    phone = phone.trim();
    if (!phone) return { valid: false, message: 'Teléfono vacío' };
    if (!/^\+\d{1,3}\s\d{8,10}$/.test(phone)) return { valid: false, message: 'Usar +XX XXXXXXXX' };
    return { valid: true, message: '✅ Válido' };
}

// Validación en tiempo real
document.getElementById('nombre').oninput = () => validarCampo('nombre');
document.getElementById('email').oninput = () => validarCampo('email');
document.getElementById('telefono').oninput = () => validarCampo('telefono');

function validarCampo(campo) {
    const input = document.getElementById(campo);
    const msg = document.getElementById(campo + '-msg');
    
    let result;
    if (campo === 'nombre') result = validateName(input.value);
    else if (campo === 'email') result = validateEmail(input.value);
    else result = validatePhone(input.value);
    
    if (!input.value.trim()) {
        input.className = '';
        msg.textContent = '';
    } else {
        input.className = result.valid ? 'valid' : 'invalid';
        msg.textContent = result.message;
        msg.className = 'message ' + (result.valid ? 'valid' : 'invalid');
    }
}

function validar() {
    const nombre = validateName(document.getElementById('nombre').value);
    const email = validateEmail(document.getElementById('email').value);
    const telefono = validatePhone(document.getElementById('telefono').value);
    
    if (nombre.valid && email.valid && telefono.valid) {
        alert('🎉 Usuario válido registrado');
    } else {
        let errores = 'Errores:\n';
        if (!nombre.valid) errores += '• ' + nombre.message + '\n';
        if (!email.valid) errores += '• ' + email.message + '\n';
        if (!telefono.valid) errores += '• ' + telefono.message + '\n';
        alert(errores);
    }
}

function cargarValido() {
    document.getElementById('nombre').value = 'Ana García';
    document.getElementById('email').value = 'ana@empresa.com';
    document.getElementById('telefono').value = '+51 987654321';
    validarCampo('nombre'); validarCampo('email'); validarCampo('telefono');
}

function cargarInvalido() {
    document.getElementById('nombre').value = 'X';
    document.getElementById('email').value = 'email-malo';
    document.getElementById('telefono').value = '123456';
    validarCampo('nombre'); validarCampo('email'); validarCampo('telefono');
}

function limpiar() {
    ['nombre', 'email', 'telefono'].forEach(campo => {
        document.getElementById(campo).value = '';
        document.getElementById(campo).className = '';
        document.getElementById(campo + '-msg').textContent = '';
    });
}