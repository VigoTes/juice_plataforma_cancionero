<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Persona;
use Illuminate\Support\Facades\Schema;

class PersonaSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $cantidad = 500000;

    Schema::disableForeignKeyConstraints();

    Persona::truncate();

    Schema::enableForeignKeyConstraints();

    $this->command->info("Creando {$cantidad} registros");

    // barra de progreso en la consola
    $progressBar = $this->command->getOutput()->createProgressBar($cantidad);

    Persona::factory()->count($cantidad)->make()->chunk(2000)->each(function ($chunk) use ($progressBar) {
      Persona::insert($chunk->toArray());
      $progressBar->advance($chunk->count());
    });

    // Finalizar la barra de progreso
    $progressBar->finish();
    $this->command->info("\nSeeder completado");
  }
}
