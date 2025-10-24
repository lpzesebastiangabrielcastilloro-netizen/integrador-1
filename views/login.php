<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Cadena de Custodia | Policía Boliviana</title>
    
 
    <link rel="stylesheet" href="/cadena_custodia/public/css/style.css">
    
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    
   
    <div class="login-container">
        
        
        <div class="login-header">
            <i class="fas fa-shield-alt" style="font-size: 60px;"></i>
            <h1>Policía Boliviana</h1>
            <p>Sistema de Gestión de Cadena de Custodia</p>
            <p style="font-size: 12px; margin-top: 5px;">Comando Departamental La Paz</p>
        </div>
        
       
        <div class="login-body">
            
            
            <?php if (isset($_SESSION['error']) && !empty($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['error']); ?></span>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            
            
            <form action="index.php?action=procesarLogin" method="POST" id="loginForm">
                
                
                <div class="input-group">
                    <label for="usuario">
                        <i class="fas fa-user"></i>
                        Usuario
                    </label>
                    <input 
                        type="text" 
                        id="usuario" 
                        name="usuario" 
                        placeholder="Ingrese su usuario"
                        required
                        autocomplete="username"
                        autofocus
                    >
                </div>
                
                
                <div class="input-group">
                    <label for="password">
                        <i class="fas fa-lock"></i>
                        Contraseña
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Ingrese su contraseña"
                        required
                        autocomplete="current-password"
                    >
                </div>
               
                <div class="remember-container">
                    <input type="checkbox" id="recordar" name="recordar">
                    <label for="recordar">Recordar mi sesión</label>
                </div>
                
                
               <a href="index.php?action=dashboard" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i>
                    Ir al Dashboard
                </a>
                
            </form>
            
        </div>
        
    
        <div class="login-footer">
            <p>
                <i class="fas fa-shield-alt"></i>
                FELCC - Fuerza Especial de Lucha Contra el Crimen
            </p>
            <p style="margin-top: 5px; font-size: 11px;">
                <i class="fas fa-code"></i>
                Sistema desarrollado bajo normativa boliviana vigente
            </p>
            <p style="margin-top: 5px; font-size: 11px; color: #999;">
                © <?php echo date('Y'); ?> - Todos los derechos reservados
            </p>
        </div>
        
    </div>

    <script src="public/js/main.js"></script>
    
</body>
</html>