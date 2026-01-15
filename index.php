<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institución Educativa - Inicio</title>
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
        
        nav {
            background-color: #34495e;
            padding: 1rem;
            text-align: center;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1.5rem;
            margin: 0 0.5rem;
            background-color: #3498db;
            border-radius: 5px;
            display: inline-block;
            transition: background-color 0.3s;
        }
        
        nav a:hover {
            background-color: #2980b9;
        }
        
        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .content {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 5px;
            background-color: #27ae60;
            color: white;
            font-weight: bold;
        }
        
        h1, h2 {
            color: #2c3e50;
            margin-bottom: 1rem;
        }
        
        footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 1rem;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <header>
        <h1>Institución Educativa</h1>
        <p>Portal Web Académico</p>
    </header>
    
    <nav>
        <a href="index.php?seccion=inicio">Inicio</a>
        <a href="index.php?seccion=unidades">Unidades</a>
        <a href="index.php?seccion=contacto">Contacto</a>
    </nav>
    
    <div class="container">
        <div class="content">
            <?php
            if (isset($_GET['seccion'])) {
                $seccion = $_GET['seccion'];
                
                echo '<div class="alert">';
                echo 'Ha seleccionado la sección: <strong>' . htmlspecialchars($seccion) . '</strong>';
                echo '</div>';
                
                switch ($seccion) {
                    case 'inicio':
                        echo '<h2>Bienvenido al Portal Educativo</h2>';
                        echo '<p>Este es el portal web de nuestra institución educativa. Aquí podrás encontrar información sobre nuestras unidades académicas y ponerte en contacto con nosotros.</p>';
                        echo '<p>Utiliza el menú de navegación superior para explorar las diferentes secciones.</p>';
                        break;
                    
                    case 'unidades':
                        echo '<h2>Nuestras Unidades Académicas</h2>';
                        echo '<ul style="margin-left: 2rem; margin-top: 1rem;">';
                        echo '<li><strong>Ciencias:</strong> Física, Química, Biología</li>';
                        echo '<li><strong>Matemáticas:</strong> Álgebra, Cálculo, Estadística</li>';
                        echo '<li><strong>Humanidades:</strong> Literatura, Historia, Filosofía</li>';
                        echo '<li><strong>Tecnología:</strong> Informática, Programación, Redes</li>';
                        echo '</ul>';
                        break;
                    
                    case 'contacto':
                        echo '<h2>Formulario de Contacto</h2>';
                        echo '<p>Complete el siguiente formulario para ponerse en contacto con nosotros:</p>';
                        include 'formulario.php';
                        break;
                    
                    default:
                        echo '<h2>Sección no encontrada</h2>';
                        echo '<p>La sección solicitada no existe.</p>';
                }
            } else {
                echo '<h2>Bienvenido</h2>';
                echo '<p>Seleccione una sección del menú superior para comenzar a navegar.</p>';
                echo '<p><strong>Instrucciones:</strong> Use los enlaces en la barra de navegación para explorar el sitio. Los datos de navegación se envían usando el método GET de PHP.</p>';
            }
            ?>
        </div>
    </div>
    
    <footer>
        <p>&copy; 2026 Institución Educativa | Proyecto PHP - Miguel Izquierdo </p>
    </footer>
</body>
</html>