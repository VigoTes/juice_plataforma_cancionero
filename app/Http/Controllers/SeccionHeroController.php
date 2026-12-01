<?php

namespace App\Http\Controllers;

use App\Models\ErrorSistema;
use App\Models\SeccionHero;
use App\Models\Usuario;
use App\Utils\Permiso;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SeccionHeroController extends Controller
{
  public function listar()
  {
    Usuario::verificar_permiso_logeado(Permiso::SeccionHero_Gestionar);

    SeccionHero::poblarHeroesInicialesSiNoExisten();
    $heroes = SeccionHero::orderBy('codSeccionHero', 'ASC')->get();

    return view('seccion_hero.listar', compact('heroes'));
  }

  public function editar($id)
  {
    Usuario::verificar_permiso_logeado(Permiso::SeccionHero_Gestionar);

    $hero = SeccionHero::findOrFail($id);
    $action = route('seccion_hero.actualizar');

    return view('seccion_hero.editar', compact('hero', 'action'));
  }

  public function actualizar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::SeccionHero_Gestionar);

    try {
      DB::beginTransaction();

      $hero = SeccionHero::findOrFail($request->codSeccionHero);

      if ($hero->codigo_unico === 'seleccion_oficial') {
        $codDesktop = $request->codArchivoDesktop ?: $hero->codArchivoDesktop;
        if (empty($codDesktop)) {
          throw new Exception("La imagen de fondo para Desktop es obligatoria.");
        }
      }

      $hero->setDataFromRequest($request);
      $hero->save();

      DB::commit();

      return redirect()->route('seccion_hero.editar', $hero->codSeccionHero)
        ->with('datos_ok', 'Hero "' . $hero->nombre . '" actualizado exitosamente.');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->back()->with('datos_error', $msj)->withInput();
    }
  }
}
