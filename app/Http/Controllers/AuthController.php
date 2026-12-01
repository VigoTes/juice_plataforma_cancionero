<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Utils\Configuracion;
use App\Debug;
use App\Models\LogeoHistorial;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\HasApiTokens;
use App\Utils\Permiso;

class AuthController extends Controller
{


  public function logearse(Request $request)
  {

    $data = $request->validate([
      'email' => 'required',
      'password' => 'required'
    ], [
      'email.required' => 'Ingrese email',
      'password.required' => 'Ingrese Contraseña',
    ]);

    $email = $request->get('email');
    $query = Usuario::where('email', '=', $email)->get();

    if ($query->count() != 0) {

      $user = $query[0];

      if (!$user->estaActivo()) {
        return back()->withErrors(['email' => 'El usuario fue desactivado anteriormente, solicite su activación con administración.'])
          ->withInput([request('email')]);
      }



      $hashp = $query[0]->password; // guardamos la contraseña cifrada de la BD en hashp
      $password = $request->get('password');    //guardamos la contraseña ingresada en password

      if (password_verify($password, $hashp)) {


        if (Auth::attempt($request->only('email', 'password'))) { //este attempt es para que el Auth se inicie
          return LogeoHistorial::registrarLogeo();
        }
      } else {

        return back()->withErrors(['password' => 'Contraseña no válida'])->withInput([request('password')]);
      }
    } else {

      return back()->withErrors(['email' => 'email inválido'])->withInput([request('email')]);
    }
  }

  public function cerrar_sesion()
  {
    Auth::logout();
    return redirect()->route('user.ver_login');
  }

  public function ver_login()
  {
    try {
      Usuario::getUsuarioLogeado();
      //si hay alguien logeado

      return redirect()->route('user.home');
    } catch (\Throwable $th) {
      return view('Login');
    }
  }


  public function home()
  {
    if (is_null(Auth::id()))
      return redirect()->route('user.ver_login');

    try {
      $logeado = Usuario::getUsuarioLogeado();
    } catch (\Throwable $th) {
      return redirect()->route('user.ver_login');
    }

    return view('Bienvenido', compact('logeado'));
  }



  public function paginaEnMantenimiento()
  {

    if (Configuracion::estamosEnMantenimiento)
      return view('Mantenimiento');

    return redirect()->route('user.ver_login');
  }

  public function api_login(Request $request)
  {

    $request->validate([
      'email' => 'required|string|email',
      'password' => 'required|string',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
      throw ValidationException::withMessages([
        'email' => ['Las credenciales proporcionadas son incorrectas.'],
      ]);
    }

    return response()->json([
      'token' => $user->createToken('auth_token')->plainTextToken
    ]);
  }

  public function no_autorizado()
  {
    return view('Layout.no_autorizado');
  }
}
