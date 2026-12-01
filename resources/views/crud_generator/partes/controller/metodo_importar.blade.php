public function import_json(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::{{ $modelname }}_Gestionar);
    
    try {
      DB::beginTransaction();
      
      $datos = json_decode($request->input('datos'), true); // Recibe el array JSON desde el JS del modal
      
      if (!$datos || !is_array($datos)) {
        return redirect()->route('{{ $routename }}.listar')->with('datos_error', 'No se recibieron datos válidos para importar.');
      }

      $cantidad_creados = 0;
      
      foreach ($datos as $fila_leida) {
        ${{ $objectname }} = new {{ $modelname }}();
          
{!! $asignacion_campos_excel_generado !!}
          
        ${{ $objectname }}->save();
        $cantidad_creados++;
      }

      DB::commit();

      return redirect()->route('{{ $routename }}.listar')->with('datos_ok', "Se importaron exitosamente $cantidad_creados {{ $labelplural }}");
        
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('{{ $routename }}.listar')->with('datos_error', $msj);
    }
  }