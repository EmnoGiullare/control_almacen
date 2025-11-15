<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CtrPlantillas extends Controller
{
    //funcion que se encargara pasar parametros a la plantilla
    public function mostrarPaginaInicio()
    {
        $contenido = CtrPlantillas::cargarPlantillas();
        return view('inicio', $contenido);
    }

    // funcion para mostrar el formulario de edicion
    public function mostrarFormilario()
    {
        $contenido = CtrPlantillas::cargarPlantillas();

        return view('edicion_plantilla', $contenido);
    }

    // funcion para guardar la plantilla de inicio
    public function guardarPlantilla(Request $request)
    {
        // validando los datos
        $request->validate([
            'mensaje' => 'required|string'
        ]);

        // recuperra el mensaje
        $mensaje = $request->input('mensaje');

        try {
            // Guardar el archivo
            Storage::disk('local')->put("plantillas/presentacion.html", $mensaje);

            // redireccionamiento a la pagina de origen
            return redirect()->back()->with("resultado", ["estatus" => true, "mensaje" => 'Plantilla Guardada exitosamente.']);
        } catch (\Exception $e) {
            // redireccionamiento a la pagina de origen
            return redirect()->back()->with("resultado", ["estatus" => false, "mensaje" => 'Ocurrio un error en la transaccion, ponerse en contacto con su provedoor.' . $e->getMessage()]);
        }
    }


    // Funcion para agregar elementos
    public function agergarElementos(Request $request)
    {
        // validar los campos recibidos
        $request->validate([
            'elemento' => 'required|string'
        ]);

        // recuperar datos del json
        $lista_nosotros = [];
        $ruta = "plantillas/lista_nosotros.json";

        if (Storage::disk('local')->exists($ruta)) {
            $lista_nosotros = json_decode(Storage::disk('local')->get($ruta), true);
        }

        // agregar nuevo elemento
        $lista_nosotros[] = $request->input('elemento');

        Storage::disk('local')->put($ruta, json_encode($lista_nosotros));

        return redirect()->back()->with("resultado", ["estatus" => true, "mensaje" => 'Elemento agregado exitosamente.']);
    }

    public function eliminarElemento($indice)
    {
        // recuperacion de elementos
        $lista_nosotros = [];
        $ruta = "plantillas/lista_nosotros.json";

        if (Storage::disk('local')->exists($ruta)) {
            $lista_nosotros = json_decode(Storage::disk('local')->get($ruta), true);
        }

        // Elimar el elemento que esta por indice.
        if (isset($lista_nosotros[$indice])) {
            unset($lista_nosotros[$indice]);
            $lista_nosotros = array_values($lista_nosotros);
            Storage::disk('local')->put($ruta, json_encode($lista_nosotros));
        }
        return redirect()->back()->with("resultado", ["estatus" => true, "mensaje" => 'Elemento eliminado exitosamente.']);
    }


    private static function cargarPlantillas()
    {
        $ruta = "plantillas/presentacion.html";
        // comprobar si mi archivo de plantilla existe
        if (Storage::disk('local')->exists($ruta)) {
            // recuperar el contenido de la plantilla
            $contenido = Storage::disk('local')->get($ruta);
        } else {
            // si el archivo no existe, utilizar un valor por defecto.
            $contenido = '<p>
                En&nbsp;<strong><span class="highlight" style="color: rgb(241, 196, 15)">Herrer&iacute;a DEl Roble</span></strong>, nos enorgullece ofrecer soluciones en metalurgia desde hace m&aacute;s
                de&nbsp;<strong><span class="highlight">20 a&ntilde;os</span></strong>. Nuestra experiencia y <strong>dedicaci&oacute;n </strong>nos han
                convertido en l&iacute;deres
                del sector, brindando productos de alta calidad y un
                servicio personalizado.
            </p>
            <p>
                Nos especializamos en la fabricaci&oacute;n de estructuras
                <strong>met&aacute;licas</strong>, puertas, ventanas, barandales y mucho
                m&aacute;s. Cada proyecto es una oportunidad para demostrar nuestro
                compromiso con la excelencia.
            </p>';
        }

        // recuperacion de elementos
        $lista_nosotros = [];
        $ruta = "plantillas/lista_nosotros.json";

        if (Storage::disk('local')->exists($ruta)) {
            $lista_nosotros = json_decode(Storage::disk('local')->get($ruta), true);
        }

        return [
            'contenido' => $contenido,
            'lista_nosotros' => $lista_nosotros
        ];
    }
}
