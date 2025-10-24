
document.addEventListener('DOMContentLoaded', function() {
    
    console.log('✅ Sistema de Cadena de Custodia iniciado');
    
 
    
    const loginForm = document.getElementById('loginForm');
    
    if (loginForm) {
        
        loginForm.addEventListener('submit', function(e) {
            
          
            const usuario = document.getElementById('usuario').value.trim();
            const password = document.getElementById('password').value.trim();
            
    
            if (usuario === '' || password === '') {
                e.preventDefault();
                mostrarAlerta('Por favor complete todos los campos', 'error');
                return false;
            }
            
            
            if (password.length < 4) {
                e.preventDefault();
                mostrarAlerta('La contraseña debe tener al menos 4 caracteres', 'error');
                return false;
            }
            
            
            const btnLogin = loginForm.querySelector('.btn-login');
            btnLogin.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verificando...';
            btnLogin.disabled = true;
        });
    }
    
  
    
    const alerts = document.querySelectorAll('.alert');
    
    if (alerts.length > 0) {
        setTimeout(function() {
            alerts.forEach(function(alert) {
                alert.style.animation = 'desaparecer 0.5s ease-in-out';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            });
        }, 5000);
    }
    
   
    
    const menuItems = document.querySelectorAll('.menu-item');
    
    menuItems.forEach(function(item) {
        item.addEventListener('click', function(e) {
            
            if (this.getAttribute('href') === '#') {
                e.preventDefault();
                mostrarAlerta('Módulo en desarrollo', 'info');
            }
        });
    });
    
   
    
    const btnLogout = document.querySelector('.btn-logout-nav');
    
    if (btnLogout) {
        btnLogout.addEventListener('click', function(e) {
            if (!confirm('¿Está seguro que desea cerrar sesión?')) {
                e.preventDefault();
            }
        });
    }
    
   
    
    const fechaActual = document.querySelector('.fecha-actual');
    
    if (fechaActual) {
        setInterval(function() {
            const ahora = new Date();
            const hora = ahora.getHours().toString().padStart(2, '0');
            const minutos = ahora.getMinutes().toString().padStart(2, '0');
            const segundos = ahora.getSeconds().toString().padStart(2, '0');
            
            
            if (!fechaActual.querySelector('.hora-actual')) {
                const horaSpan = document.createElement('span');
                horaSpan.className = 'hora-actual';
                horaSpan.style.marginLeft = '15px';
                horaSpan.style.fontWeight = 'bold';
                fechaActual.appendChild(horaSpan);
            }
            
            const horaSpan = fechaActual.querySelector('.hora-actual');
            horaSpan.textContent = `${hora}:${minutos}:${segundos}`;
        }, 1000);
    }
    
});



function mostrarAlerta(mensaje, tipo = 'info') {
    
  
    const alerta = document.createElement('div');
    alerta.className = `alert alert-${tipo}`;
    
  
    let icono = 'fa-info-circle';
    if (tipo === 'error') icono = 'fa-exclamation-circle';
    if (tipo === 'success') icono = 'fa-check-circle';
    if (tipo === 'warning') icono = 'fa-exclamation-triangle';
    
    alerta.innerHTML = `
        <i class="fas ${icono}"></i>
        <span>${mensaje}</span>
    `;
    
 
    const loginBody = document.querySelector('.login-body');
    if (loginBody) {
        loginBody.insertBefore(alerta, loginBody.firstChild);
    }
    
  
    setTimeout(function() {
        alerta.style.animation = 'desaparecer 0.5s ease-in-out';
        setTimeout(function() {
            alerta.remove();
        }, 500);
    }, 5000);
}


const style = document.createElement('style');
style.textContent = `
    @keyframes desaparecer {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }
`;
document.head.appendChild(style);