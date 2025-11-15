<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class CargarBaseDatos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:cargar-base-datos {tablas}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Comando que se utilizara para reestablecer los registros que se encuentran dentro de la base de datos mediante archivos de tipo JSON.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // recuperrar las tablas a cargar
        $tablas = explode(',', $this->argument('tablas'));
        // presentar mensaje en consola
        $this->info('Cargando la base de datos desde el respaldo en servidor...');
        $this->info('');
        $this->info('');

        if (in_array('todos', $tablas)) {
            $this->cargarEmpleados();
            $this->cargarConsumibles();
            $this->cargarHerramientas();
        }
        // cargar los datos del empleado
        if (in_array('empleados', $tablas)) {
            $this->cargarEmpleados();
        }
        // cargar los datos del empleado
        if (in_array('consumibles', $tablas)) {
            $this->cargarConsumibles();
        }
        // cargar los datos del empleado
        if (in_array('herramientas', $tablas)) {
            $this->cargarHerramientas();
        }
    }

    // funcion para cargar los datos de los empleados
    public function cargarEmpleados()
    {

        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/usuario.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de usuarios no exsiste.');
            $this->info('');
        } else {
            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('users')->insert(
                        [
                            'name' => $dato['name'],
                            'email' => $dato['email'],
                            'email_verified_at' => $dato['email_verified_at'],
                            'password' => Hash::make($dato['password']),
                            'created_at' => $dato['created_at']
                        ]
                    );
                    $this->info("El usuario {$dato['name']} se ha cargado correctamente. \n");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("El usuario {$dato['name']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }

        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/roles.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de roles no exsiste.');
            $this->info('');
        } else {

            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('tbl_roles')->insert(
                        [
                            'rol' => $dato['rol'],
                            'created_at' => $dato['created_at'],
                        ]
                    );
                    $this->info("El rol {$dato['rol']} se ha cargado correctamente.");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("El rol {$dato['rol']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }

        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/turnos.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de turnos no exsiste.');
            $this->info('');
        } else {

            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('tbl_turnos')->insert(
                        [
                            'turno' => $dato['turno'],
                            'created_at' => $dato['created_at'],
                        ]
                    );
                    $this->info("El turno {$dato['turno']} se ha cargado correctamente.");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("El turno {$dato['turno']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }


        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/departamentos.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de departamentos no exsiste.');
            $this->info('');
        } else {

            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('tbl_departamentos')->insert(
                        [
                            'departamento' => $dato['departamento'],
                            'created_at' => $dato['created_at'],
                        ]
                    );
                    $this->info("El departamento {$dato['departamento']} se ha cargado correctamente.");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("El departamento {$dato['departamento']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }


        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/empleados.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de empleados no exsiste.');
            $this->info('');
        } else {

            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('tbl_empleados')->insert(
                        [
                            'nombre' => $dato['nombre'],
                            'rol_id' => $dato['rol_id'],
                            'departamentos_id' => $dato['departamentos_id'],
                            'turno_id' => $dato['turno_id'],
                            'user_id' => $dato['user_id'],
                            'created_at' => $dato['created_at'],
                        ]
                    );
                    $this->info("El empleado {$dato['nombre']} se ha cargado correctamente.");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("El empleado {$dato['nombre']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }
    }

    // funcion para cargar los datos de los Consumibles
    public function cargarConsumibles()
    {

        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/tipos_consumible.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de tipo de consumible no exsiste.');
            $this->info('');
        } else {
            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('tbl_tiposconsumible')->insert(
                        [
                            'tipo' => $dato['tipo'],
                            'created_at' => $dato['created_at']
                        ]
                    );
                    $this->info("El tipo {$dato['tipo']} se ha cargado correctamente. \n");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("El tipo {$dato['tipo']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }

        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/consumible.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de consumibles no exsiste.');
            $this->info('');
        } else {

            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('tbl_consumible')->insert(
                        [
                            'folio' => $dato['folio'],
                            'nombre' => $dato['nombre'],
                            'cantidad' => $dato['cantidad'],
                            'tipo_id' => $dato['tipo_id'],
                            'descripcion' => $dato['descripcion'],
                            'created_at' => $dato['created_at'],
                        ]
                    );
                    $this->info("El consumible {$dato['nombre']} se ha cargado correctamente.");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("El consumible {$dato['nombre']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }
    }

    // funcion para cargar los datos de los Consumibles
    public function cargarHerramientas()
    {

        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/marcas.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de marcas no exsiste.');
            $this->info('');
        } else {
            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('tbl_marcas')->insert(
                        [
                            'marca' => $dato['marca'],
                            'created_at' => $dato['created_at']
                        ]
                    );
                    $this->info("El marca {$dato['marca']} se ha cargado correctamente. \n");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("El marca {$dato['marca']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }

        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/modelos.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de modelos no exsiste.');
            $this->info('');
        } else {
            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('tbl_modelos')->insert(
                        [
                            'modelo' => $dato['modelo'],
                            'created_at' => $dato['created_at']
                        ]
                    );
                    $this->info("El modelo {$dato['modelo']} se ha cargado correctamente. \n");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("El modelo {$dato['modelo']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }

        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/nombre_herramientas.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de nombres_herramientas no exsiste.');
            $this->info('');
        } else {
            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('tbl_nombreherramientas')->insert(
                        [
                            'nombre' => $dato['nombre'],
                            'descripcion' => $dato['descripcion'],
                            'created_at' => $dato['created_at']
                        ]
                    );
                    $this->info("El nombre {$dato['nombre']} se ha cargado correctamente. \n");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("El nombre {$dato['nombre']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }

        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/unidades_medida.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de unidades no exsiste.');
            $this->info('');
        } else {
            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('tbl_unidadesmedida')->insert(
                        [
                            'unidad_medida' => $dato['unidad_medida'],
                            'created_at' => $dato['created_at']
                        ]
                    );
                    $this->info("El unidad {$dato['unidad_medida']} se ha cargado correctamente. \n");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("El unidad {$dato['unidad_medida']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }

        // definir ruta del archivo JSON
        $ruta = 'recuperacionDB/herramientas.json';
        // cargar los datos si existe el archivo
        if (!Storage::exists($ruta)) {
            $this->error('El archivo de herramientas no exsiste.');
            $this->info('');
        } else {

            // recuperar los datos
            $datos = json_decode(Storage::get($ruta), true);

            // recorrer los datos para el registro
            foreach ($datos as $dato) {
                // crear el registro
                try {
                    DB::table('tbl_herramientas')->insert(
                        [
                            'folio' => $dato['folio'],
                            'nombre_id' => $dato['nombre_id'],
                            'nueva' => $dato['nueva'],
                            'notas' => $dato['notas'],
                            'prestada' => $dato['prestada'],
                            'medida' => $dato['medida'],
                            'unidad_id' => $dato['unidad_id'],
                            'marca_id' => $dato['marca_id'],
                            'modelo_id' => $dato['modelo_id'],
                            'created_at' => $dato['created_at'],
                        ]
                    );
                    $this->info("La herramienta {$dato['folio']} se ha cargado correctamente.");
                    $this->info('');
                } catch (\Exception $e) {
                    $this->error("La herramienta {$dato['folio']} se no se ha cargado correctamente. \n" . $e->getMessage());
                    $this->info('');
                }
            }
        }
    }
}
