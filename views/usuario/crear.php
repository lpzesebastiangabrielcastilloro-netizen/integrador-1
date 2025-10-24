<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - Sistema de Cadena de Custodia</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-body">
    
   
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-shield-alt"></i>
            <span>Sistema de Cadena de Custodia</span>
        </div>
        <div class="navbar-user">
            <i class="fas fa-user-circle"></i>
            <span><?php echo htmlspecialchars($_SESSION['nombre_completo']); ?></span>
            <a href="index.php?action=logout" class="btn-logout-nav">
                <i class="fas fa-sign-out-alt"></i>
                Salir
            </a>
        </div>
    </nav>
    
   
    <div class="dashboard-container">
        
        
        <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        
        <main class="main-content">
            
            <div class="breadcrumb">
                <a href="index.php?action=dashboard"><i class="fas fa-home"></i> Inicio</a>
                <span>/</span>
                <a href="index.php?controller=usuario&action=listar">Usuarios</a>
                <span>/</span>
                <span>Crear Usuario</span>
            </div>
            
           
            <div class="page-header">
                <div>
                    <h1>
                        <i class="fas fa-user-plus"></i>
                        Crear Nuevo Usuario
                    </h1>
                    <p>Complete el formulario para registrar un nuevo usuario</p>
                </div>
                <a href="index.php?controller=usuario&action=listar" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Volver
                </a>
            </div>
            
          
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
                </div>
            <?php endif; ?>
            
            
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-edit"></i> Formulario de Registro</h3>
                </div>
                
                <div class="card-body">
                    
                    <form action="index.php?controller=usuario&action=guardar" method="POST" id="formCrearUsuario">
                        
                        <div class="form-row">
                            
                            
                            <div class="form-group col-md-6">
                                <label for="nombre">
                                    <i class="fas fa-user"></i>
                                    Nombre <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="nombre" 
                                    name="nombre" 
                                    placeholder="Ej: Carlos"
                                    required
                                    maxlength="100"
                                >
                            </div>
                            
                            
                            <div class="form-group col-md-6">
                                <label for="apellido">
                                    <i class="fas fa-user"></i>
                                    Apellido <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="apellido" 
                                    name="apellido" 
                                    placeholder="Ej: Mamani Quispe"
                                    required
                                    maxlength="100"
                                >
                            </div>
                            
                        </div>
                        
                        <div class="form-row">
                            
                            
                            <div class="form-group col-md-4">
                                <label for="ci">
                                    <i class="fas fa-id-card"></i>
                                    Cédula de Identidad <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="ci" 
                                    name="ci" 
                                    placeholder="Ej: 4567890"
                                    required
                                    maxlength="20"
                                >
                            </div>
                            
                            
                            <div class="form-group col-md-4">
                                <label for="cargo">
                                    <i class="fas fa-briefcase"></i>
                                    Cargo <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="cargo" 
                                    name="cargo" 
                                    placeholder="Ej: Sargento 1ro"
                                    required
                                    maxlength="100"
                                >
                            </div>
                            
                         
                            <div class="form-group col-md-4">
                                <label for="rol">
                                    <i class="fas fa-shield-alt"></i>
                                    Rol <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" id="rol" name="rol" required>
                                    <option value="">Seleccione un rol</option>
                                    <option value="administrador">Administrador</option>
                                    <option value="investigador">Investigador</option>
                                    <option value="fiscal">Fiscal</option>
                                    <option value="perito">Perito</option>
                                    <option value="almacen">Encargado de Almacén</option>
                                </select>
                            </div>
                            
                        </div>
                        
                        <div class="form-row">
                            
                           
                            <div class="form-group col-md-6">
                                <label for="usuario">
                                    <i class="fas fa-user-circle"></i>
                                    Nombre de Usuario <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="usuario" 
                                    name="usuario" 
                                    placeholder="Ej: cmamani"
                                    required
                                    maxlength="50"
                                >
                                <small class="form-text">Sin espacios, solo letras y números</small>
                            </div>
                            
                           
                            <div class="form-group col-md-6">
                                <label for="email">
                                    <i class="fas fa-envelope"></i>
                                    Correo Electrónico
                                </label>
                                <input 
                                    type="email" 
                                    class="form-control" 
                                    id="email" 
                                    name="email" 
                                    placeholder="Ej: cmamani@policia.gob.bo"
                                    maxlength="100"
                                >
                            </div>
                            
                        </div>
                        
                        <div class="form-row">
                            
                            
                            <div class="form-group col-md-6">
                                <label for="password">
                                    <i class="fas fa-lock"></i>
                                    Contraseña <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="password" 
                                    class="form-control" 
                                    id="password" 
                                    name="password" 
                                    placeholder="Ingrese contraseña"
                                    required
                                    minlength="6"
                                >
                                <small class="form-text">Mínimo 6 caracteres</small>
                            </div>
                            
                            
                            <div class="form-group col-md-6">
                                <label for="estado">
                                    <i class="fas fa-toggle-on"></i>
                                    Estado <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" id="estado" name="estado" required>
                                    <option value="activo" selected>Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                </select>
                            </div>
                            
                        </div>
                        
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Nota:</strong> Los campos marcados con <span class="text-danger">*</span> son obligatorios.
                        </div>
                        
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Guardar Usuario
                            </button>
                            <a href="index.php?controller=usuario&action=listar" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                                Cancelar
                            </a>
                        </div>
                        
                    </form>
                    
                </div>
            </div>
            
        </main>
        
    </div>
    
    <script src="public/js/main.js"></script>
    <script>
       
        document.getElementById('formCrearUsuario').addEventListener('submit', function(e) {
            const usuario = document.getElementById('usuario').value.trim();
            const password = document.getElementById('password').value;
            
            
            if (usuario.includes(' ')) {
                e.preventDefault();
                alert(' El nombre de usuario no puede contener espacios');
                return false;
            }
            
           
            if (password.length < 6) {
                e.preventDefault();
                alert(' La contraseña debe tener al menos 6 caracteres');
                return false;
            }
        });
    </script>
</body>
</html>