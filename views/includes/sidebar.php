
<aside class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-user-shield"></i>
        <div class="user-info">
            <h3><?php echo htmlspecialchars($_SESSION['nombre_completo']); ?></h3>
            <p><?php echo htmlspecialchars($_SESSION['cargo']); ?></p>
            <span class="badge-rol badge-<?php echo $_SESSION['rol']; ?>">
                <?php echo strtoupper($_SESSION['rol']); ?>
            </span>
        </div>
    </div>
    
    <nav class="sidebar-menu">
        <a href="index.php?action=dashboard" class="menu-item">
            <i class="fas fa-home"></i>
            <span>Inicio</span>
        </a>
        <a href="#" class="menu-item">
            <i class="fas fa-folder-open"></i>
            <span>Casos</span>
        </a>
        <a href="#" class="menu-item">
            <i class="fas fa-box"></i>
            <span>Evidencias</span>
        </a>
        <a href="#" class="menu-item">
            <i class="fas fa-exchange-alt"></i>
            <span>Transferencias</span>
        </a>
        <a href="#" class="menu-item">
            <i class="fas fa-microscope"></i>
            <span>Análisis Forense</span>
        </a>
        <a href="#" class="menu-item">
            <i class="fas fa-chart-bar"></i>
            <span>Reportes</span>
        </a>
        <a href="#" class="menu-item">
            <i class="fas fa-history"></i>
            <span>Auditoría</span>
        </a>
        <?php if ($_SESSION['rol'] == 'administrador'): ?>
        <a href="index.php?controller=usuario&action=listar" class="menu-item">
            <i class="fas fa-users-cog"></i>
            <span>Usuarios</span>
        </a>
        <?php endif; ?>
    </nav>
</aside>