<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Faker\Factory as Faker;
use App\Models\User;
use App\Models\modelname;
use Exception;

class CrudmodelnameTest extends DuskTestCase
{
    /**
     * Tiempo de espera (se obtiene desde el .env)
     * Si no están configurado, se usa 1000ms (1seg) por defecto.
     */
    private function getDeltaTime()
    {
      return env('TEST_DELTA_TIME', 1000);
    }

    /**
     * Comando para correr solo este test:
     * php artisan dusk tests/Browser/CrudmodelnameTest.php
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
        $delta_time = $this->getDeltaTime();;

        $browser->visit('/routename/listar')
                ->pause($delta_time)
                ->assertSee(strtoupper('labelplural'));
    }

    public function crearRegistro(Browser $browser)
    {
        $delta_time = $this->getDeltaTime();
        $faker = Faker::create('es_ES');

        $browser->click('@registrar_objectname')
                ->pause($delta_time)
{dusk_crear_campos_generado}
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
        $delta_time = $this->getDeltaTime();
        $faker = Faker::create('es_ES');

        // Obtenemos el último registro
        $ultimoRegistro = modelname::orderBy('primarykeyname', 'DESC')->first();
        $id = $ultimoRegistro->primarykeyname;

        $browser->click('@boton_editar_' . $id)
                ->pause($delta_time)
{dusk_editar_campos_generado}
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
        $delta_time = $this->getDeltaTime();

        // Obtenemos el último registro
        $ultimoRegistro = modelname::orderBy('primarykeyname', 'DESC')->first();
        $id = $ultimoRegistro->primarykeyname;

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