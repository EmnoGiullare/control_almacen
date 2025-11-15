<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edición de plantilla</title>
    <script src="https://cdn.tiny.cloud/1/mofmuljmimim4xtblu2uzc42j8mqb73bxsm79bh8mf1xu5ce/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
        }

        .form-container h1 {
            text-align: center;
        }

        .form-container button {
            display: block;
            width: 100%;
            padding: 10px;
            font-size: 16px;
            background-color: #333;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }

        .form-container button:hover {
            background-color: #555;
        }

        .lista-nosotros {
            margin-top: 20px;
        }

        .lista-nosotros ul {
            list-style-type: none;
            padding: 0;
        }

        .lista-nosotros ul li {
            background-color: #fff;
            margin: 10px 0;
            padding: 10px;
            border-left: 5px solid #ffcc00;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .lista-nosotros ul li button {
            background-color: #ff4444;
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }

        .lista-nosotros ul li button:hover {
            background-color: #cc0000;
        }

        .logout-button {
            background-color: #ff4444;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .logout-button:hover {
            background-color: #cc0000;
        }
    </style>
    <script>
        // Inicializa TinyMCE para ambos textareas
        tinymce.init({
            selector: '.texto_enriquecido', // Selecciona todos los textareas con la clase texto_enriquecido
            plugins: 'lists link image table code help textcolor',
            toolbar: 'undo redo | styles | bold italic | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | code',
            height: 300,
            menubar: false,
        });

        // Sincroniza TinyMCE antes de enviar cualquier formulario
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                // Sincroniza el contenido de TinyMCE con los textareas
                tinymce.triggerSave();
            });
        });
    </script>

</head>

<body>

    <div class="form-container">
        <form action="{{route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-button">Cerrar sesion</button>
        </form>
    </div>
    <div class="form-container">



        <h1>Edición de Bienvenida</h1>
        <!-- Formulario para editar el mensaje de bienvenida -->
        <form action="{{ route('guardar.plantilla') }}" method="POST">
            @csrf
            <label for="mensaje">Mensaje de bienvenida:</label>
            <textarea name="mensaje" id="mensaje" class="texto_enriquecido" placeholder="Escribe tu mensaje de bienvenida aquí...">{!!$contenido!!}</textarea>
            <br><br>
            <button type="submit">Guardar plantilla</button>
        </form>
        <div class="lista-nosotros">
            <h2>Editar lista "Nosotros"</h2>
            <form action="{{ route('agregar.elemento.nosotros') }}" method="POST">
                @csrf
                <label for="elemento">Nuevo elemento:</label>
                <textarea name="elemento" id="elemento" class="texto_enriquecido" placeholder="Escribe un nuevo elemento..."></textarea>
                <br><br>
                <button type="submit">Agregar elemento</button>
            </form>

            <!-- Lista de elementos "Nosotros" -->
            <ul>
                @foreach($lista_nosotros as $indice => $elemento)
                <li>
                    {!! $elemento !!}
                    <form action="{{ route('eliminar.elemento.nosotros', $indice) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Eliminar</button>
                    </form>
                </li>
                @endforeach
            </ul>
        </div>
    </div>



</body>

</html>