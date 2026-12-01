@php
  $limit = min($maxLength, 30);
@endphp
@switch($type)
  @case('number_input')
    ->type('{{ $name }}', $faker->randomNumber(3))
  @break

  @case('date')
    ->type('{{ $name }}', date('d/m/Y'))
  @break

  @default
    ->type('{{ $name }}', $faker->text({{ $limit }}))
@endswitch
