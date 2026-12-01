<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GenerateCrudServerSideRendered extends Command
{
  /**
   * Nombre del comando.
   *
   * @var string
   */
  protected $signature = 'crud:generate:ssr';

  /**
   * Descripción del comando.
   *
   * @var string
   */
  protected $description = 'Genera un CRUD de tipo SSR basado en los parametros';

  /**
   * Parámetros para la generación del CRUD.
   * Defina aquí los parámetros para su CRUD.
   *
   * @var array
   */
  protected $params = [
    'tablename' => 'producto',            // nombre original de la tabla en base de datos
    'primarykeyname' => 'codProducto',     // nombre de la columna que es la clave primaria
    'modelname' => 'Producto',             // nombre del modelo
    'controllername' => 'ProductoController',  // nombre del controlador
    'routename' => 'producto',             // nombre de la ruta
    'objectname' => 'producto',           // nombre de los objetos que se va a instanciar
    'namespacemodel' => 'App\Models',                 // el namespace en el que se creará el modelo
    'listmodelsname' => 'lista_productos',      // nombre de la variable para listados
    'labelsingular' => 'Producto',     // etiqueta singular para usar en front como label (puede contener espacios)
    'labelplural' => 'Productos',     // etiqueta plural para usar en front como label (puede contener espacios)
    'viewfoldername' => 'producto',        // nombre de la carpeta en la que se crearán las vistas
    'modelgenero' => 'M',           // Femenino(F) / Masculino(M)
    'tiene_importable' => true,
    'archivo_plantilla' => 'excel_plantilla.xlsx',    // Ruta del archivo excel plantilla para importar (Debe estar en la carpeta 'Public')

    // Tipos de campos disponible: text_input, number_input, textarea, date
    //  El atributo 'filtro_busqueda' indica si el campo debe ser condiderado como filtro para búsqueda en la vista 'listar' (Valor Default -> false)
    //  El atributo 'importable' indica si el campo será considerado en la importacion de excel (Valor Default -> true)
    'fields' => [
      [
        'name' => 'nombre',
        'label' => 'Nombre del Producto',
        'type' => 'text_input',
        'required' => true,
        'max_length' => 200,
        'filtro_busqueda' => true,
      ],
      [
        'name' => 'codigo_barras',
        'label' => 'Código de Barras',
        'type' => 'text_input',
        'required' => false,
        'max_length' => 50,
        'importable' => true,
        'filtro_busqueda' => true,
      ],
      [
        'name' => 'precio',
        'label' => 'Precio (S/.)',
        'type' => 'number_input',
        'required' => true,
        'max_length' => 10,
      ],
      [
        'name' => 'stock',
        'label' => 'Stock Actual',
        'type' => 'number_input',
        'required' => true,
        'max_length' => 11,
        'filtro_busqueda' => true,
      ],
      [
        'name' => 'descripcion',
        'label' => 'Descripción',
        'type' => 'textarea',
        'required' => false,
        'max_length' => 500,
      ],
      [
        'name' => 'fecha_vencimiento',
        'label' => 'Fecha de Vencimiento',
        'type' => 'date',
        'required' => true,
        'max_length' => 10,
        'filtro_busqueda' => true,
      ],
    ],
  ];


  /**
   * Rutas de las plantillas y destinos de los archivos
   *
   * @var array
   */
  protected $templates = [
    'model' => [
      'source' => '/resources/views/crud_generator/ssr/cg_model.php',
      'destination' => '{namespacemodel}/{modelname}.php'
    ],
    'controller' => [
      'source' => '/resources/views/crud_generator/ssr/cg_controller.php',
      'destination' => 'app/Http/Controllers/{controllername}.php'
    ],
    'routes' => [
      'source' => '/resources/views/crud_generator/ssr/cg_router.php',
      'destination' => 'app/Routers/Router{modelname}.php'
    ],

    'creareditar' => [
      'source' => '/resources/views/crud_generator/ssr/cg_creareditar.blade.php',
      'destination' => 'resources/views/{viewfoldername}/creareditar.blade.php'
    ],
    'excel' => [
      'source' => '/resources/views/crud_generator/ssr/cg_excel.blade.php',
      'destination' => 'resources/views/{viewfoldername}/excel.blade.php'
    ],
    'listar' => [
      'source' => '/resources/views/crud_generator/ssr/cg_listar.blade.php',
      'destination' => 'resources/views/{viewfoldername}/listar.blade.php'
    ],
    'test_dusk' => [
      'source' => '/resources/views/crud_generator/ssr/cg_test.blade.php',
      'destination' => 'tests/Browser/Crud{modelname}Test.php'
    ]
  ];

  /**
   * Ejecución del comando.
   *
   * @return mixed
   */
  public function handle()
  {

    if ($this->params['modelgenero'] == 'M') {
      $this->params['adjectivegenero'] = 'Nuevo';
      $this->params['articlegenero'] = 'el';
      $this->params['thisgenero'] = 'este';
    } elseif ($this->params['modelgenero'] == 'F') {
      $this->params['adjectivegenero'] = 'Nueva';
      $this->params['articlegenero'] = 'la';
      $this->params['thisgenero'] = 'esta';
    }

    $this->procesarFields();

    // Mostrar los parámetros que se utilizarán
    $this->info('Generando CRUD SSR con los siguientes parámetros:');
    foreach ($this->params as $key => $value) {
      $this->info("- {$key}: {$value}");
    }

    // Crear los directorios necesarios
    $this->createDirectories();

    // Generar los archivos
    $this->generateFiles();

    $this->info('CRUD SSR generado exitosamente para ' . $this->params['modelname']); // Mensaje de éxito
  }

  /**
   * Procesa el array de 'fields' y genera los fragmentos de código para las plantillas
   */
  protected function procesarFields()
  {
    $fields = $this->params['fields'] ?? [];

    $htmlInputs = "";          // Para cg_creareditar.blade.php
    $jsValidation = "";        // Para cg_creareditar.blade.php (validarFormulario)
    $fieldsLimpiarEstilos = [];       // Para cg_creareditar.blade.php (limpiarEstilos)

    $tableHeaders = "";        // Para cg_listar.blade.php (thead)
    $tableBody = "";           // Para cg_listar.blade.php (tbody)

    $excelHeaders = "";        // Para cg_excel.blade.php
    $excelBody = "";           // Para cg_excel.blade.php

    $validacionesModelo = "";    // Para cg_model.php (setDataFromRequest)
    $metodosFechaModelo = "";    // Para cg_model.php (getFecha, getFechaEscrita)

    $jsDatepicker = "";        // Para cg_listar.blade.php (campo Fecha)

    $filtrosController = "";    // Para cg_controller.php (comp_filtros)
    $asignacionCampos = "";    // Para cg_controller.php

    $duskCrear = "";    // Para cg_test.blade.php
    $duskEditar = "";

    $tieneImportable = $this->params['tiene_importable'] ?? false;

    // Importable
    $listaCampos = []; // Para cg_model.php   Acumula los nombres de los campos para el botón JS

    $pk = $this->params['primarykeyname'];
    $dataVistaPK = [
      'name' => $pk,
      'label' => 'COD',
      'type' => 'text_input', // Usará 'contains' por defecto
    ];
    $filtrosController .= view('crud_generator.partes.controller.filtro', $dataVistaPK)->render() . "\n";

    foreach ($fields as $field) {
      $name = $field['name'];
      $label = $field['label'];
      $type = $field['type'] ?? 'text_input';
      $required = $field['required'] ?? false;
      $maxLength = $field['max_length'] ?? 255;
      $namePascal = Str::studly($name);
      $filtro_busqueda = $field['filtro_busqueda'] ?? false;
      $esImportable = $field['importable'] ?? true;

      $dataVista = [
        'name' => $name,
        'label' => $label,
        'type' => $type,
        'namePascal' => $namePascal,
        'objectname' => $this->params['objectname'],
        'maxLength' => $maxLength
      ];

      // INPUTS HTML
      $htmlInputs .= view('crud_generator.partes.inputs.inputs', $dataVista)->render() . "\n";

      // LIMPIAR ESTILOS JS
      $fieldsLimpiarEstilos[] = "'$name'";

      // VALIDACIÓN JS
      if ($required) {
        $jsValidation .= view('crud_generator.partes.js.validation', $dataVista)->render() . "\n";
      }

      // TABLA Y EXCEL (Header)
      $headerHtml = view('crud_generator.partes.table.header', $dataVista)->render() . "\n";
      $tableHeaders .= $headerHtml;
      $excelHeaders .= $headerHtml;

      // TABLA Y EXCEL (Body)
      $bodyHtml = view('crud_generator.partes.table.body', $dataVista)->render() . "\n";
      $tableBody .= $bodyHtml;
      $excelBody .= $bodyHtml;

      // MODELO - SETTERS
      $validacionesModelo .= view('crud_generator.partes.model.setter', $dataVista)->render() . "\n";

      // MODELO - GETTERS
      if ($type == 'date') {
        $metodosFechaModelo .= view('crud_generator.partes.model.getter_date', $dataVista)->render() . "\n";
        $jsDatepicker .= view('crud_generator.partes.js.datepicker_init', $dataVista)->render() . "\n";
      }

      // CONTROLADOR - FILTROS
      if ($filtro_busqueda) {
        $filtrosController .= view('crud_generator.partes.controller.filtro', $dataVista)->render() . "\n";
      }

      // TEST DUSK - Generar comandos de llenado con Faker
      $comandoDusk = view('crud_generator.partes.tests.campos_dusk', $dataVista)->render() . "\n";
      $duskCrear .= $comandoDusk;
      $duskEditar .= $comandoDusk;

      // IMPORTABLE EXCEL
      if ($tieneImportable && $esImportable) {
        $asignacionCampos .= view('crud_generator.partes.importable.asignacion_campos', $dataVista)->render() . "\n";

        $listaCampos[] = $name;

        if ($type == 'date') {
          $listaCamposFecha[] = $name;
        }
      }
    }

    $jsDatepickerBlock = "";

    if (!empty($jsDatepicker)) {
      $jsDatepickerBlock = view('crud_generator.partes.js.datepicker_config')->render();
    }

    // --- PLACEHOLDERS ---

    // Vista Crear/Editar
    $this->params['{html_inputs_generado}'] = $htmlInputs;
    $this->params['{js_validation_generado}'] = $jsValidation;
    $this->params['{js_limpiar_estilos_generado}'] = "[" . implode(", ", $fieldsLimpiarEstilos) . "]";

    $this->params['{date_config_generado}'] = $jsDatepickerBlock;
    $this->params['{js_datepicker_generado}'] = $jsDatepicker;

    // Vista Listar
    $this->params['{table_headers_generado}'] = $tableHeaders;
    $this->params['{table_body_generado}'] = $tableBody;

    // Vista Excel
    $this->params['{excel_headers_generado}'] = $excelHeaders;
    $this->params['{excel_body_generado}'] = $excelBody;

    // Modelo
    $this->params['{validaciones_modelo_generado}'] = $validacionesModelo;
    $this->params['{metodos_fecha_generado}'] = $metodosFechaModelo;

    // Controlador
    $this->params['{filtros_controller_generado}'] = $filtrosController;
    $this->params['{asignacion_campos_excel_generado}'] = $asignacionCampos;

    // Test
    $this->params['{dusk_crear_campos_generado}'] = $duskCrear;
    $this->params['{dusk_editar_campos_generado}'] = $duskEditar;

    // Importable
    $metodoImportar = "";
    $rutaImportar = "";
    $botonImportar = "";

    if ($tieneImportable) {
      $this->params['array_campos_js'] = "['" . implode("', '", $listaCampos) . "']";
      $this->params['array_campos_fecha_js'] = "['" . implode("', '", $listaCamposFecha) . "']";

      $rutaPlantilla = $this->params['archivo_plantilla'] ?? '';

      if ($rutaPlantilla !== '') {
        // Si hay ruta, generamos el código de Blade para el asset
        $this->params['{ruta_plantilla_generado}'] = view('crud_generator.partes.views.ruta_plantilla', ['ruta_plantilla' => $rutaPlantilla])->render();
      } else {
        // Si no hay ruta, lo dejamos en blanco
        $this->params['{ruta_plantilla_generado}'] = "";
      }

      // Variables para inyectar en los blade
      $datosImportable = array_merge($this->params, [
        'asignacion_campos_excel_generado' => $asignacionCampos
      ]);

      $metodoImportar = view('crud_generator.partes.controller.metodo_importar', $datosImportable)->render();
      $rutaImportar = view('crud_generator.partes.routes.ruta_importar', $datosImportable)->render();
      $botonImportar = File::get(base_path('resources/views/crud_generator/partes/views/boton_importar.blade.php'));
      $botonImportar = $this->replaceParameters($botonImportar) . "\n";
    }

    $this->params['{metodo_importar_generado}'] = $metodoImportar;
    $this->params['{ruta_importar_generada}'] = $rutaImportar;
    $this->params['{boton_importar_generado}'] = $botonImportar;

    // Eliminar el array original 'fields' para que no cause conflicto en str_replace
    unset($this->params['fields']);
  }

  /**
   * Crea los directorios necesarios si no existen.
   *
   * @return void
   */
  protected function createDirectories()
  {
    // Crear directorio para las vistas
    $viewPath = base_path('resources/views/' . $this->params['viewfoldername']);
    if (!File::exists($viewPath)) {
      File::makeDirectory($viewPath, 0755, true);
      $this->info("Directorio creado: {$viewPath}");
    }

    // Crear directorio para el modelo
    $modelPath = base_path(str_replace('\\', '/', $this->params['namespacemodel']));
    if (!File::exists($modelPath)) {
      File::makeDirectory($modelPath, 0755, true);
      $this->info("Directorio creado: {$modelPath}");
    }
  }

  /**
   * Genera los archivos del CRUD.
   *
   * @return void
   */
  protected function generateFiles()
  {
    foreach ($this->templates as $name => $paths) {
      $this->generateFile($paths['source'], $paths['destination']);
    }
  }

  /**
   * Genera cada archivo.
   *
   * @param string $templatePath
   * @param string $destinationPath
   * @return void
   */
  protected function generateFile($templatePath, $destinationPath)
  {
    // Verificar si existe la plantilla
    $templateFullPath = base_path($templatePath);
    if (!File::exists($templateFullPath)) {
      $this->error("La plantilla no existe: {$templateFullPath}");
      return;
    }

    // Leer la plantilla
    $templateContent = File::get($templateFullPath);

    // Reemplazar los parámetros en la plantilla
    $fileContent = $this->replaceParameters($templateContent);

    // Preparar la ruta de destino
    $destination = $this->preparePath($destinationPath);
    $destinationFullPath = base_path($destination);

    // Crear el directorio de destino si no existe
    $destinationDir = dirname($destinationFullPath);
    if (!File::exists($destinationDir)) {
      File::makeDirectory($destinationDir, 0755, true);
    }

    // Guardar el archivo
    File::put($destinationFullPath, $fileContent);

    $this->info("Archivo creado: {$destination}");
  }

  /**
   * Reemplaza los parámetros en la plantilla.
   *
   * @param string $content
   * @return string
   */
  protected function replaceParameters($content)
  {
    $params = $this->params;

    // Ordenamos por longitud (de mayor a menor) para evitar que variables cortas rompan a las largas durante el reemplazo
    uksort($params, function ($a, $b) {
      return strlen($b) - strlen($a);
    });

    foreach ($params as $param => $value) {
      // Si el value no es string, lo saltamos
      if (!is_string($value)) continue;
      $content = str_replace($param, $value, $content);
    }

    return $content;
  }

  /**
   * Prepara la ruta de destino reemplazando los parámetros.
   *
   * @param string $path
   * @return string
   */
  protected function preparePath($path)
  {
    foreach ($this->params as $param => $value) {
      if (strpos($param, '_generado') === false && is_string($value)) {
        $path = str_replace('{' . $param . '}', $value, $path);
      }
    }

    return $path;
  }
}
