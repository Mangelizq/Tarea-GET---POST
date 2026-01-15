<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensaje Enviado - Institución Educativa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            line-height: 1.6;
        }
        
        header {
            background-color: #2c3e50;
            color: white;
            padding: 1.5rem 0;
            text-align: center;
        }
        
        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .content {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .success {
            padding: 1.5rem;
            margin-bottom: 2rem;
            border-radius: 5px;
            background-color: #27ae60;
            color: white;
            text-align: center;
        }
        
        .success h2 {
            color: white;
            margin-bottom: 0.5rem;
        }
        
        .data-box {
            background-color: #ecf0f1;
            padding: 1.5rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border-left: 4px solid #3498db;
        }
        
        .data-item {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #bdc3c7;
        }
        
        .data-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .label {
            font-weight: bold;
            color: #2c3e50;
            display: block;
            margin-bottom: 0.3rem;
        }
        
        .value {
            color: #34495e;
            font-size: 1.1rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 1.5rem;
            transition: background-color 0.3s;
        }
        
        .btn:hover {
            background-color: #2980b9;
        }
        
        .info-box {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
            padding: 1rem;
            border-radius: 5px;
            margin-top: 1.5rem;
        }
        
        footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 1rem;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>Institución Educativa</h1>
        <p>Confirmación de Contacto</p>
    </header>
    
    <div class="container">
        <div class="content">
            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                
                $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : 'No especificado';
                $email = isset($_POST['email']) ? $_POST['email'] : 'No especificado';
                $mensaje = isset($_POST['mensaje']) ? $_POST['mensaje'] : 'Sin mensaje';
                
                echo '<div class="success">';
                echo '<h2>¡Mensaje enviado correctamente!</h2>';
                echo '<p>Hemos recibido su información de contacto.</p>';
                echo '</div>';
                
                echo '<h3 style="color: #2c3e50; margin-bottom: 1rem;">Datos recibidos por método POST:</h3>';
                
                echo '<div class="data-box">';
                
                echo '<div class="data-item">';
                echo '<span class="label">Nombre:</span>';
                echo '<span class="value">' . htmlspecialchars($nombre) . '</span>';
                echo '</div>';
                
                echo '<div class="data-item">';
                echo '<span class="label">Correo electrónico:</span>';
                echo '<span class="value">' . htmlspecialchars($email) . '</span>';
                echo '</div>';
                
                if (!empty($mensaje)) {
                    echo '<div class="data-item">';
                    echo '<span class="label">Mensaje:</span>';
                    echo '<div class="value" style="margin-top: 0.5rem; white-space: pre-wrap;">' . htmlspecialchars($mensaje) . '</div>';
                    echo '</div>';
                }
                
                echo '</div>';
                
                // Información técnica
                echo '<div class="info-box">';
                echo '<strong>Información técnica:</strong><br>';
                echo 'Los datos fueron recibidos mediante el método <strong>POST</strong> de PHP.<br>';
                echo 'Método de envío: <strong>' . $_SERVER['REQUEST_METHOD'] . '</strong>';
                echo '</div>';
                
                // Botón para volver
                echo '<a href="index.php" class="btn">← Volver al Inicio</a>';
                
            } else {
                // Si no se enviaron datos por POST
                echo '<div style="padding: 2rem; text-align: center; color: #e74c3c;">';
                echo '<h2>Error</h2>';
                echo '<p>No se recibieron datos del formulario.</p>';
                echo '<p>Por favor, complete el formulario de contacto.</p>';
                echo '<a href="index.php?seccion=contacto" class="btn" style="margin-top: 1rem;">Ir al Formulario</a>';
                echo '</div>';
            }
            ?>
        </div>
    </div>
    
    <footer>
        <p>&copy; 2026 Institución Educativa | Proyecto PHP - Miguel Izquierdo </p>
    </footer>
</body>
</html>