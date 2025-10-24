<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Cadena de Custodia</title>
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
        
       
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        
        <main class="main-content">
            
            
            <div class="welcome-header">
                <div>
                    <h1>
                        <i class="fas fa-check-circle"></i>
                        ¡Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?>!
                    </h1>
                    <p>
                        Has ingresado como <strong><?php echo strtoupper($_SESSION['rol']); ?></strong> | 
                        <?php echo htmlspecialchars($_SESSION['cargo']); ?>
                    </p>
                </div>
                <div class="fecha-actual">
                    <i class="fas fa-calendar-alt"></i>
                    <?php 
                        date_default_timezone_set('America/La_Paz');
                        setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'Spanish_Bolivia');
                        echo strftime("%A, %d de %B de %Y"); 
                    ?>
                </div>
            </div>
            
           
            <div class="stats-grid">
                
                
                <div class="stat-card stat-primary">
                    <div class="stat-icon">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_casos; ?></h3>
                        <p>Casos Registrados</p>
                    </div>
                </div>
                
            
                <div class="stat-card stat-success">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_evidencias; ?></h3>
                        <p>Evidencias Registradas</p>
                    </div>
                </div>
                
                
                <div class="stat-card stat-warning">
                    <div class="stat-icon">
                        <i class="fas fa-microscope"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_en_analisis; ?></h3>
                        <p>En Análisis Forense</p>
                    </div>
                </div>
                
                
                <div class="stat-card stat-info">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $total_usuarios; ?></h3>
                        <p>Usuarios Activos</p>
                    </div>
                </div>
                
            </div>
            
           
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-folder-open"></i> Últimos Casos Registrados</h3>
                    <a href="#" class="btn btn-sm btn-primary">
                        Ver todos
                    </a>
                </div>
                <div class="card-body">
                    
                    <?php if (count($ultimos_casos) > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Número de Caso</th>
                                        <th>Tipo de Delito</th>
                                        <th>Fecha de Apertura</th>
                                        <th>Investigador</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ultimos_casos as $caso): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($caso['numero_caso']); ?></strong>
                                            </td>
                                            <td><?php echo htmlspecialchars($caso['tipo_delito']); ?></td>
                                            <td>
                                                <i class="fas fa-calendar"></i>
                                                <?php echo date('d/m/Y', strtotime($caso['fecha_apertura'])); ?>
                                            </td>
                                            <td>
                                                <i class="fas fa-user"></i>
                                                <?php echo htmlspecialchars($caso['nombre'] . ' ' . $caso['apellido']); ?>
                                            </td>
                                            <td>
                                                <?php
                                                    $badge_class = '';
                                                    switch($caso['estado_caso']) {
                                                        case 'abierto':
                                                            $badge_class = 'badge-info';
                                                            break;
                                                        case 'en_investigacion':
                                                            $badge_class = 'badge-warning';
                                                            break;
                                                        case 'cerrado':
                                                            $badge_class = 'badge-success';
                                                            break;
                                                    }
                                                ?>
                                                <span class="badge <?php echo $badge_class; ?>">
                                                    <?php echo strtoupper(str_replace('_', ' ', $caso['estado_caso'])); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-folder-open"></i>
                            <p>No hay casos registrados aún</p>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
            
           
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-box"></i> Últimas Evidencias Registradas</h3>
                    <a href="#" class="btn btn-sm btn-primary">
                        Ver todas
                    </a>
                </div>
                <div class="card-body">
                    
                    <?php if (count($ultimas_evidencias) > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Código</th>
                                        <th>Tipo</th>
                                        <th>Descripción</th>
                                        <th>Caso</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ultimas_evidencias as $evidencia): ?>
                                        <tr>
                                            <td>
                                                <strong class="text-primary">
                                                    <?php echo htmlspecialchars($evidencia['codigo_unico']); ?>
                                                </strong>
                                            </td>
                                            <td>
                                                <i class="fas fa-tag"></i>
                                                <?php echo htmlspecialchars($evidencia['tipo_evidencia']); ?>
                                            </td>
                                            <td>
                                                <?php 
                                                    $descripcion = $evidencia['descripcion'];
                                                    echo htmlspecialchars(strlen($descripcion) > 50 ? substr($descripcion, 0, 50) . '...' : $descripcion);
                                                ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-info">
                                                    <?php echo htmlspecialchars($evidencia['numero_caso']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <i class="fas fa-calendar"></i>
                                                <?php echo date('d/m/Y', strtotime($evidencia['fecha_recoleccion'])); ?>
                                            </td>
                                            <td>
                                                <?php
                                                    $badge_class = '';
                                                    switch($evidencia['estado_evidencia']) {
                                                        case 'recolectada':
                                                            $badge_class = 'badge-info';
                                                            break;
                                                        case 'almacenada':
                                                            $badge_class = 'badge-success';
                                                            break;
                                                        case 'en_analisis':
                                                            $badge_class = 'badge-warning';
                                                            break;
                                                        case 'entregada':
                                                            $badge_class = 'badge-secondary';
                                                            break;
                                                    }
                                                ?>
                                                <span class="badge <?php echo $badge_class; ?>">
                                                    <?php echo strtoupper(str_replace('_', ' ', $evidencia['estado_evidencia'])); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-box"></i>
                            <p>No hay evidencias registradas aún</p>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
            
           
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-chart-pie"></i> Casos por Tipo de Delito</h3>
                </div>
                <div class="card-body">
                    
                    <?php if (count($casos_por_delito) > 0): ?>
                        <div class="stats-list">
                            <?php foreach ($casos_por_delito as $stat): ?>
                                <div class="stat-item">
                                    <div class="stat-label">
                                        <i class="fas fa-gavel"></i>
                                        <?php echo htmlspecialchars($stat['tipo_delito']); ?>
                                    </div>
                                    <div class="stat-value">
                                        <span class="badge badge-primary">
                                            <?php echo $stat['cantidad']; ?> casos
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-chart-pie"></i>
                            <p>No hay estadísticas disponibles</p>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
            
        </main>
        
    </div>
    
    <script src="public/js/main.js"></script>
</body>
</html>