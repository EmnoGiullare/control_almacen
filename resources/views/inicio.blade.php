<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Herrería El Roble</title>
    <style>
        /* Estilos generales */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
            line-height: 1.6;
        }

        header {
            background-color: #222;
            color: #fff;
            padding: 60px 0;
            text-align: center;
        }

        header p {
            font-size: 1.2em;
            margin-top: 10px;
        }

        nav {
            background-color: #333;
            padding: 15px;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 20px;
            font-size: 1.1em;
            font-weight: bold;
        }

        nav a:hover {
            color: #ffcc00;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .welcome {
            text-align: center;
            padding: 40px 20px;
        }

        .welcome p {
            font-size: 1.1em;
            margin-bottom: 20px;
        }

        .highlight {
            color: #ffcc00;
            font-weight: bold;
        }

        .about-us {
            margin-top: 40px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 10px;
        }

        .about-us h3 {
            font-size: 2em;
            margin-bottom: 20px;
            color: #222;
        }

        .about-us ul {
            list-style-type: none;
            padding: 0;
        }

        .about-us ul li {
            background-color: #fff;
            margin: 15px 0;
            padding: 15px;
            border-left: 5px solid #ffcc00;
            font-size: 1.1em;
        }

        .services {
            margin-top: 40px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 10px;
        }

        .services h3 {
            font-size: 2em;
            margin-bottom: 20px;
            color: #222;
        }

        .services ul {
            list-style-type: none;
            padding: 0;
        }

        .services ul li {
            background-color: #fff;
            margin: 15px 0;
            padding: 15px;
            border-left: 5px solid #ffcc00;
            font-size: 1.1em;
        }

        footer {
            background-color: #222;
            color: #fff;
            text-align: center;
            padding: 30px 0;
            margin-top: 40px;
        }

        footer p {
            margin: 0;
            font-size: 1em;
        }
    </style>
</head>

<body>

    <!-- Encabezado -->
    <header>
        <h1>Herrería El Roble</h1>
        <p>Calidad y durabilidad en cada pieza</p>
    </header>

    <!-- Navegación flotante -->
    <nav>
        <a href="#inicio">Inicio</a>
        <a href="#nosotros">Nosotros</a>
        <a href="#servicios">Servicios</a>
    </nav>

    <!-- Contenido principal -->
    <div class="container">
        <!-- Sección de bienvenida -->
        <section id="inicio" class="welcome">
            {!! $contenido !!}
        </section>

        <!-- Sección "Nosotros" -->
        <section id="nosotros" class="about-us">
            <h3>¿Por qué elegirnos?</h3>
            <ul>

                <!-- carga dinamica de los elementos -->
                @foreach($lista_nosotros as $indice => $elemento)
                <li>
                    {!! $elemento !!}
                </li>
                @endforeach

            </ul>
        </section>

        <!-- Sección de servicios -->
        <section id="servicios" class="services">
            <h3>Nuestros Servicios</h3>
            <ul>
                <li>Puertas y ventanas de hierro forjado.</li>
                <li>Estructuras metálicas para construcción.</li>
                <li>Barandales y pasamanos personalizados.</li>
                <li>Muebles de metal para interiores y exteriores.</li>
                <li>Reparación y mantenimiento de estructuras metálicas.</li>
            </ul>
        </section>
    </div>

    <!-- Pie de página -->
    <footer>
        <p>&copy; 2023 Herrería El Roble. Todos los derechos reservados.</p>
    </footer>

</body>

</html>