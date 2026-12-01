<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Persona;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Persona>
 */
class PersonaFactory extends Factory
{
  /**
   * The name of the factory's corresponding model.
   *
   * @var string
   */
  protected $model = Persona::class;

  /**
   * Define the model's default state.
   *
   * @return array
   */
  public function definition()
  {
    $fechaNacimiento = $this->faker->dateTimeBetween('-70 years', '-18 years');
    $fechaInscripcion = $this->faker->dateTimeBetween($fechaNacimiento, $fechaNacimiento->format('Y-m-d H:i:s') . ' +2 months');
    $fechaEmision = $this->faker->dateTimeBetween('-5 years', 'now');
    $fechaCaducidad = (clone $fechaEmision)->modify('+8 years');

    $apellidoPaterno = $this->faker->lastName;
    $apellidoMaterno = $this->faker->lastName;


    return [
      'dni' => $this->faker->unique()->numerify('########'),
      'apellido_paterno' => $apellidoPaterno,
      'apellido_materno' => $apellidoMaterno,
      'nombres' => $this->faker->firstName . ' ' . $this->faker->firstName, 
      'fecha_nacimiento' => $fechaNacimiento->format('Y-m-d'),
      'fecha_inscripcion' => $fechaInscripcion->format('Y-m-d'),
      'fecha_emision' => $fechaEmision->format('Y-m-d'),
      'fecha_caducidad' => $fechaCaducidad->format('Y-m-d'),
      'ubigeo_nacimiento' => $this->faker->numerify('1501##'),
      'ubigeo_direccion' => $this->faker->numerify('1501##'),
      'direccion' => $this->faker->streetAddress,
      'sexo' => $this->faker->randomElement(['M', 'F']),
      'estado_civil' => $this->faker->randomElement(['SOLTERO', 'CASADO', 'DIVORCIADO', 'VIUDO']),
      'dig_ruc' => $this->faker->randomDigit(),
      'madre' => $this->faker->firstName('female') . ' ' . $apellidoMaterno,
      'padre' => $this->faker->firstName('male') . ' ' . $apellidoPaterno,
    ];
  }
}
