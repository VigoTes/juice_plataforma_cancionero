<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Faker\Factory as Faker;
use App\Models\User;
use App\Models\Entrada;
use Exception;

class TestCrudEntrada extends DuskTestCase
{
  /**
   * Tiempo de espera
   */
  const DeltaTime = 1000;

  /**
   * Comando para correr solo este test:
   * php artisan dusk tests/Browser/TestCrudEntrada.php
   */
  public function testFlujoCompleto()
  {
    if (!env('TEST_USER_EMAIL') || !env('TEST_USER_PASSWORD')) {
      throw new Exception('ERROR: Las variables TEST_USER_EMAIL y TEST_USER_PASSWORD deben estar definidas en el archivo .env para ejecutar este test.');
    }

    $email = env('TEST_USER_EMAIL');
    $user = User::where('email', $email)->first();

    if (!$user) {
      throw new Exception("ERROR: El usuario de prueba con email '$email' no existe en la base de datos.");
    }

    $this->browse(function (Browser $browser) use ($user) {
      $browser->loginAs($user);

      $this->listarRegistro($browser);
      $this->crearRegistro($browser);
      $this->listarRegistro($browser);
      $this->editarRegistro($browser);
      $this->listarRegistro($browser);
      $this->eliminarRegistro($browser);
    });
  }

  public function listarRegistro(Browser $browser)
  {
    $delta_time = static::DeltaTime;

    $browser->visit('/entrada/listar')
      ->pause($delta_time)
      ->assertSee(strtoupper('Entradas'));
  }

  public function crearRegistro(Browser $browser)
  {
    $delta_time = static::DeltaTime;
    $faker = Faker::create('es_ES');

    $browser->click('@registrar_entrada')
      ->pause($delta_time)
      ->type('titulo', $faker->text(30))

      ->type('fh_creacion', date('d/m/Y'))

      ->type('slug', $faker->text(30))

      ->script("document.getElementById('codCategoria').selectedIndex = 1;")

      ->type('estado', $faker->randomNumber(3))

      ->type('descripcion', $faker->text(30))

      ->type('url_foto', $faker->text(30))

      ->type('contenido', $faker->text(30))


      ->pause($delta_time)
      ->press('Guardar')
      ->pause($delta_time)
      ->waitFor('.swal2-confirm')
      ->assertSee('¿Desea guardar')
      ->press('.swal2-confirm')
      ->pause($delta_time)
      ->assertSee('registrado exitosamente')
      ->pause($delta_time);
  }

  public function editarRegistro(Browser $browser)
  {
    $delta_time = static::DeltaTime;
    $faker = Faker::create('es_ES');

    // Obtenemos el último registro
    $ultimoRegistro = Entrada::orderBy('codEntrada', 'DESC')->first();
    $id = $ultimoRegistro->codEntrada;

    $browser->click('@boton_editar_' . $id)
      ->pause($delta_time)
      ->type('titulo', $faker->text(30))

      ->type('codUsuarioCreador', $faker->randomNumber(3))

      ->type('fh_creacion', date('d/m/Y'))

      ->type('slug', $faker->text(30))

      ->script("document.getElementById('codCategoria').selectedIndex = 1;")

      ->type('estado', $faker->randomNumber(3))

      ->type('descripcion', $faker->text(30))

      ->type('url_foto', $faker->text(30))

      ->type('contenido', $faker->text(30))


      ->pause($delta_time)
      ->press('Guardar')
      ->pause($delta_time)
      ->waitFor('.swal2-confirm')
      ->assertSee('¿Desea guardar')
      ->press('.swal2-confirm')
      ->pause($delta_time)
      ->assertSee('actualizado exitosamente')
      ->pause($delta_time);
  }

  public function eliminarRegistro(Browser $browser)
  {
    $delta_time = static::DeltaTime;

    // Obtenemos el último registro
    $ultimoRegistro = Entrada::orderBy('codEntrada', 'DESC')->first();
    $id = $ultimoRegistro->codEntrada;

    $browser->click('@boton_eliminar_' . $id)
      ->pause($delta_time)
      ->waitFor('.swal2-confirm')
      ->assertSee('¿Desea eliminar')
      ->press('.swal2-confirm')
      ->pause($delta_time)
      ->assertSee('eliminado exitosamente')
      ->pause($delta_time);
  }
}
