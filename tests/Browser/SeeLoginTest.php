<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

use App\Debug;
use App\Models\User;
use Exception;

class SeeLoginTest extends DuskTestCase
{

  /**
   * Tiempo de espera (se obtiene desde el .env)
   * Si no están configurado, se usa 1000ms (1seg) por defecto.
   */
  private function getDeltaTime()
  {
    return env('TEST_DELTA_TIME', 1000);
  }

  /* PARA CORRER SOLO ESTE TEST
		php artisan dusk tests/Browser/SeeLoginTest.php
	*/

  public function testFlujo()
  {

    $this->browse(function (Browser $browser) {
      $delta_time = $this->getDeltaTime();

      $browser = $browser
        ->visit('/login')
        ->pause($delta_time)
        ->assertSee('Bienvenido');

      $this->probarLoginFallido($browser);
      $this->probarLoginExitoso($browser);
    });
  }

  /**
   * Prueba con datos incorrectos
   */
  public function probarLoginFallido(Browser $browser)
  {
    $delta_time = $this->getDeltaTime();

    $browser->visit('/login')
      ->type('email', 'correo_falso@prueba.com')
      ->pause($delta_time)
      ->type('password', 'clave_incorrecta_123')
      ->pause($delta_time)
      ->click('#btnLogin')
      ->pause($delta_time)
      ->assertPathIs('/login')
      ->assertPresent('.err-msg');
  }

  /**
   * Prueba con credenciales del .env
   */
  public function probarLoginExitoso(Browser $browser)
  {
    $delta_time = $this->getDeltaTime();

    $email = env('TEST_USER_EMAIL');
    $password = env('TEST_USER_PASSWORD');

    if (!$email || !$password) {
      throw new Exception('Debes definir TEST_USER_EMAIL y TEST_USER_PASSWORD en tu archivo .env');
    }

    if (!User::where('email', $email)->exists()) {
      throw new Exception("El usuario $email no existe en la base de datos de prueba.");
    }

    $browser->visit('/login')
      ->type('email', $email)
      ->pause($delta_time)
      ->type('password', $password)
      ->pause($delta_time)
      ->click('#btnLogin')
      ->pause($delta_time)
      ->assertPathIs('/');
  }
}
