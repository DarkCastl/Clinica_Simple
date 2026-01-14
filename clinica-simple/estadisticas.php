<?php
// estadisticas.php
session_start();
require_once 'config.php';

if (!isset($_SESSION['logueado'])) {
    header('Location: index.php');
    exit;
}

// Obtener estadísticas
$total_pacientes = $conexion->query("SELECT COUNT(*) as total FROM pacientes")->fetch_assoc()['total'];
$total_consultas = $conexion->query("SELECT COUNT(*) as total FROM historial")->fetch_assoc()['total'];
$ultima_consulta = $conexion->query("SELECT fecha FROM historial ORDER BY fecha DESC LIMIT 1")->fetch_assoc();
$pacientes_hoy = $conexion->query("SELECT COUNT(*) as total FROM pacientes WHERE DATE(fecha_registro) = CURDATE()")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas del Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">📊 Estadísticas</a>
            <div class="navbar-nav">
                <a class="nav-link" href="dashboard.php"><i class="bi bi-house"></i> Panel</a>
                <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Salir</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2><i class="bi bi-graph-up"></i> Estadísticas del Sistema</h2>
        
        <div class="row mt-4">
            <!-- Tarjetas de resumen -->
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-primary">
                    <div class="card-body text-center">
                        <i class="bi bi-people" style="font-size: 2.5rem;"></i>
                        <h3 class="mt-2"><?php echo $total_pacientes; ?></h3>
                        <p class="mb-0">Pacientes Totales</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-success">
                    <div class="card-body text-center">
                        <i class="bi bi-file-medical" style="font-size: 2.5rem;"></i>
                        <h3 class="mt-2"><?php echo $total_consultas; ?></h3>
                        <p class="mb-0">Consultas Realizadas</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-warning">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-day" style="font-size: 2.5rem;"></i>
                        <h3 class="mt-2"><?php echo $pacientes_hoy; ?></h3>
                        <p class="mb-0">Pacientes Hoy</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-info">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-check" style="font-size: 2.5rem;"></i>
                        <h3 class="mt-2">
                            <?php echo $ultima_consulta ? date('d/m', strtotime($ultima_consulta['fecha'])) : 'N/A'; ?>
                        </h3>
                        <p class="mb-0">Última Consulta</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Gráfico simple -->
        <div class="row mt-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Actividad Reciente</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="myChart" height="200"></canvas>
                        <script>
                            const ctx = document.getElementById('myChart').getContext('2d');
                            new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: ['Pacientes', 'Consultas', 'Hoy', 'Activos'],
                                    datasets: [{
                                        label: 'Estadísticas',
                                        data: [<?php echo $total_pacientes; ?>, <?php echo $total_consultas; ?>, <?php echo $pacientes_hoy; ?>, <?php echo min($total_pacientes, 10); ?>],
                                        backgroundColor: ['#007bff', '#28a745', '#ffc107', '#17a2b8']
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });
                        </script>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Información del Sistema</h5>
                    </div>
                    <div class="card-body">
                        <p><i class="bi bi-person"></i> <strong>Usuario:</strong> <?php echo $_SESSION['usuario']; ?></p>
                        <p><i class="bi bi-calendar"></i> <strong>Fecha:</strong> <?php echo date('d/m/Y'); ?></p>
                        <p><i class="bi bi-clock"></i> <strong>Hora:</strong> <?php echo date('H:i:s'); ?></p>
                        <p><i class="bi bi-database"></i> <strong>Base de datos:</strong> clinica_simple</p>
                        <hr>
                        <p class="text-muted small">
                            <i class="bi bi-lightbulb"></i> 
                            <strong>Consejo:</strong> Mantén actualizado el historial de tus pacientes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Lista de últimos pacientes -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Últimos Pacientes Registrados</h5>
            </div>
            <div class="card-body">
                <?php
                $ultimos_pacientes = $conexion->query("SELECT nombre, dui, fecha_registro FROM pacientes ORDER BY fecha_registro DESC LIMIT 5");
                if ($ultimos_pacientes->num_rows > 0):
                ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>DUI</th>
                                <th>Fecha Registro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($paciente = $ultimos_pacientes->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($paciente['nombre']); ?></td>
                                <td><?php echo $paciente['dui'] ?: 'No registrado'; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($paciente['fecha_registro'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p class="text-center text-muted">No hay pacientes registrados aún.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <footer class="mt-5 py-3 bg-light text-center">
        <div class="container">
            <p class="mb-0">Sistema Clínico Simple &copy; <?php echo date('Y'); ?> | <i class="bi bi-heart-pulse"></i> Salud y Tecnología</p>
        </div>
    </footer>
</body>
</html>