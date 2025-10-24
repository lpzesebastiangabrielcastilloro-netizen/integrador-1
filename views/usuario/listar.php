<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Sistema de Cadena de Custodia</title>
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
                <span>Gestión de Usuarios</span>
            </div>
            
           
            <div class="page-header">
                <div>
                    <h1>
                        <i class="fas fa-users-cog"></i>
                        Gestión de Usuarios
                    </h1>
                    <p>Administre los usuarios del sistema</p>
                </div>
                <a href="index.php?controller=usuario&action=crear" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Nuevo Usuario
                </a>
            </div>
            
           
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></span>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
                </div>
            <?php endif; ?>
            
           
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-list"></i> Listado de Usuarios</h3>
                    <div class="card-tools">
                        <span class="badge badge-info">
                            Total: <?php echo count($usuarios); ?> usuarios
                        </span>
                    </div>
                </div>
                
                <div class="card-body">
                    
                    
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre Completo</th>
                                    <th>CI</th>
                                    <th>Cargo</th>
                                    <th>Rol</th>
                                    <th>Usuario</th>
                                    <th>Estado</th>
                                    <th>Último Acceso</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($usuarios) > 0): ?>
                                    <?php foreach ($usuarios as $user): ?>
                                        <tr>
                                            <td><?php echo $user['id_usuario']; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($user['nombre'] . ' ' . $user['apellido']); ?></strong>
                                            </td>
                                            <td><?php echo htmlspecialchars($user['ci']); ?></td>
                                            <td><?php echo htmlspecialchars($user['cargo']); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $user['rol']; ?>">
                                                    <?php echo strtoupper($user['rol']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <i class="fas fa-user"></i>
                                                <?php echo htmlspecialchars($user['usuario']); ?>
                                            </td>
                                            <td>
                                                <?php if ($user['estado'] == 'activo'): ?>
                                                    <span class="badge badge-success">
                                                        <i class="fas fa-check"></i> Activo
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger">
                                                        <i class="fas fa-times"></i> Inactivo
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php 
                                                    if ($user['ultimo_acceso']) {
                                                        echo date('d/m/Y H:i', strtotime($user['ultimo_acceso']));
                                                    } else {
                                                        echo '<span style="color: #999;">Nunca</span>';
                                                    }
                                                ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="index.php?controller=usuario&action=editar&id=<?php echo $user['id_usuario']; ?>" 
                                                    class="btn btn-sm btn-warning" 
                                                    title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <?php if ($user['id_usuario'] != $_SESSION['usuario_id']): ?>
                                                        <a href="index.php?controller=usuario&action=eliminar&id=<?php echo $user['id_usuario']; ?>" 
                                                        class="btn btn-sm btn-danger" 
                                                        title="Eliminar"
                                                        onclick="return confirm('¿Está seguro de eliminar este usuario?')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                                </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            <i class="fas fa-info-circle"></i>
                                            No hay usuarios registrados
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                </div>
            </div>
            
        </main>
        
    </div>
    
    <script src="public/js/main.js"></script>
</body>
</html>