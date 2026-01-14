<?php
// historial.php - VERSIÓN CORREGIDA (sin error de columna)
require_once 'config.php';
verificarSesion();

$paciente_id = isset($_GET['paciente_id']) ? intval($_GET['paciente_id']) : 0;
$from_cita = isset($_GET['from_cita']) ? intval($_GET['from_cita']) : 0;

// Mensaje para mostrar
$mensaje = '';

// Si viene de una cita convertida, cargar datos automáticamente
$cita_data = null;
if ($from_cita > 0) {
    $cita_data = $conexion->query("SELECT * FROM agenda WHERE id = $from_cita")->fetch_assoc();
    
    // Si existe la cita pero no tiene datos de historial, marcarla como completada
    if ($cita_data && empty($cita_data['historial_id'])) {
        // Verificar si la columna existe antes de usarla
        $check_column = $conexion->query("SHOW COLUMNS FROM agenda LIKE 'consulta_realizada'");
        if ($check_column->num_rows > 0) {
            $conexion->query("UPDATE agenda SET estado = 'completada' WHERE id = $from_cita");
        } else {
            // Si no existe la columna, solo actualizar estado
            $conexion->query("UPDATE agenda SET estado = 'completada' WHERE id = $from_cita");
        }
    }
}

// Obtener paciente
$paciente = $paciente_id > 0 ? $conexion->query("SELECT * FROM pacientes WHERE id = $paciente_id")->fetch_assoc() : null;

// Obtener historial del paciente
$historial = $paciente_id > 0 ? $conexion->query("
    SELECT * FROM historial 
    WHERE paciente_id = $paciente_id 
    ORDER BY fecha DESC, id DESC
") : null;

// Procesar nuevo registro de historial
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_historial'])) {
    $paciente_id_post = intval($_POST['paciente_id']);
    $fecha = $_POST['fecha'];
    $motivo = $_POST['motivo'];
    $diagnostico = $_POST['diagnostico'];
    $tratamiento = $_POST['tratamiento'];
    $observaciones = $_POST['observaciones'];
    
    if ($paciente_id_post > 0 && !empty($fecha) && !empty($motivo)) {
        $stmt = $conexion->prepare("INSERT INTO historial (paciente_id, fecha, motivo, diagnostico, tratamiento, observaciones) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $paciente_id_post, $fecha, $motivo, $diagnostico, $tratamiento, $observaciones);
        
        if ($stmt->execute()) {
            $nuevo_historial_id = $conexion->insert_id;
            
            // Si venía de una cita, actualizar la relación
            if ($from_cita > 0) {
                // Verificar si la columna existe
                $check_column = $conexion->query("SHOW COLUMNS FROM agenda LIKE 'historial_id'");
                if ($check_column->num_rows > 0) {
                    // Si existe la columna, actualizar con el ID del historial
                    $conexion->query("UPDATE agenda SET estado = 'completada', historial_id = $nuevo_historial_id WHERE id = $from_cita");
                } else {
                    // Si no existe, solo actualizar estado
                    $conexion->query("UPDATE agenda SET estado = 'completada' WHERE id = $from_cita");
                }
            }
            
            $mensaje = '<div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i> Historial guardado correctamente
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>';
            $from_cita = 0; // Resetear
        }
        $stmt->close();
    }
}

// Eliminar registro de historial
if (isset($_GET['eliminar'])) {
    $historial_id = intval($_GET['eliminar']);
    $conexion->query("DELETE FROM historial WHERE id = $historial_id");
    $mensaje = '<div class="alert alert-info alert-dismissible fade show">
        <i class="bi bi-info-circle me-2"></i> Registro eliminado
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial Médico - Clínica Simple</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .historial-card {
            border-left: 4px solid #3498db;
            border-radius: 8px;
            margin-bottom: 1rem;
            background: white;
        }
        
        .from-cita {
            border-left-color: #f39c12;
            background: #fff8e1;
        }
    </style>
</head>
<body>
    <?php include 'menu_lateral.php'; ?>
    
    <div id="main-content">
        <div class="container mt-4">
            
            <!-- Mensajes -->
            <?php echo $mensaje; ?>
            
            <!-- Si viene de cita convertida -->
            <?php if ($from_cita > 0 && $cita_data): ?>
            <div class="alert alert-info alert-dismissible fade show">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Completando cita convertida</strong><br>
                Los datos de la cita han sido cargados en el formulario.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>
            
            <!-- Formulario de historial -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-file-medical me-2"></i>
                        <?php if ($paciente): ?>
                        Nuevo Registro: <?php echo htmlspecialchars($paciente['nombre']); ?>
                        <?php else: ?>
                        Nuevo Registro de Historial
                        <?php endif; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <?php if ($paciente): ?>
                        <input type="hidden" name="paciente_id" value="<?php echo $paciente_id; ?>">
                        <?php endif; ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Fecha de Consulta *</label>
                                    <input type="date" name="fecha" class="form-control" 
                                           value="<?php echo $cita_data ? $cita_data['fecha'] : date('Y-m-d'); ?>" 
                                           required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Motivo de Consulta *</label>
                                    <textarea name="motivo" class="form-control" rows="3" required><?php echo $cita_data ? htmlspecialchars($cita_data['motivo']) : ''; ?></textarea>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Diagnóstico</label>
                                    <textarea name="diagnostico" class="form-control" rows="3" placeholder="Diagnóstico médico..."></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Tratamiento Indicado</label>
                                    <textarea name="tratamiento" class="form-control" rows="3" placeholder="Medicamentos, procedimientos, recomendaciones..."></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Observaciones Adicionales</label>
                            <textarea name="observaciones" class="form-control" rows="2" placeholder="Notas adicionales..."></textarea>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" name="guardar_historial" class="btn btn-success btn-lg">
                                <i class="bi bi-save me-1"></i> Guardar Historial
                            </button>
                            
                            <?php if ($paciente): ?>
                            <a href="pacientes.php" class="btn btn-secondary ms-2">
                                <i class="bi bi-arrow-left me-1"></i> Volver a Pacientes
                            </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Historial existente -->
            <?php if ($paciente && $historial && $historial->num_rows > 0): ?>
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2"></i>
                        Historial Médico Anterior
                    </h5>
                </div>
                <div class="card-body">
                    <?php while($registro = $historial->fetch_assoc()): 
                        $es_de_cita = ($from_cita > 0 && $registro['id'] == $from_cita);
                    ?>
                    <div class="historial-card p-3 <?php echo $es_de_cita ? 'from-cita' : ''; ?>">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="mb-1">
                                    <i class="bi bi-calendar me-1"></i>
                                    <?php echo date('d/m/Y', strtotime($registro['fecha'])); ?>
                                    <?php if ($es_de_cita): ?>
                                    <span class="badge bg-warning ms-2">De cita convertida</span>
                                    <?php endif; ?>
                                </h6>
                                <p class="mb-1"><strong>Motivo:</strong> <?php echo nl2br(htmlspecialchars($registro['motivo'])); ?></p>
                            </div>
                            <div>
                                <a href="?paciente_id=<?php echo $paciente_id; ?>&eliminar=<?php echo $registro['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('¿Eliminar este registro?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                        
                        <?php if (!empty($registro['diagnostico'])): ?>
                        <p class="mb-1"><strong>Diagnóstico:</strong> <?php echo nl2br(htmlspecialchars($registro['diagnostico'])); ?></p>
                        <?php endif; ?>
                        
                        <?php if (!empty($registro['tratamiento'])): ?>
                        <p class="mb-1"><strong>Tratamiento:</strong> <?php echo nl2br(htmlspecialchars($registro['tratamiento'])); ?></p>
                        <?php endif; ?>
                        
                        <?php if (!empty($registro['observaciones'])): ?>
                        <p class="mb-0"><strong>Observaciones:</strong> <?php echo nl2br(htmlspecialchars($registro['observaciones'])); ?></p>
                        <?php endif; ?>
                        
                        <div class="text-end mt-2">
                            <small class="text-muted">
                                <i class="bi bi-clock"></i>
                                Registrado: <?php echo date('H:i', strtotime($registro['fecha_registro'])); ?>
                            </small>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-cerrar alertas después de 5 segundos
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Si viene de cita, resaltar el formulario
        <?php if ($from_cita > 0): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            form.style.border = '2px solid #f39c12';
            form.style.borderRadius = '10px';
            form.style.padding = '1rem';
            form.style.backgroundColor = '#fff8e1';
        });
        <?php endif; ?>
    </script>
</body>
</html>