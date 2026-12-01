<?php

namespace App\Utils;

class RegionHelper
{
    /**
     * Retorna un arreglo asociativo con los departamentos/regiones del Perú.
     */
    public static function getRegiones()
    {
        return [
            'amazonas' => 'Amazonas',
            'ancash' => 'Áncash',
            'apurimac' => 'Apurímac',
            'arequipa' => 'Arequipa',
            'ayacucho' => 'Ayacucho',
            'cajamarca' => 'Cajamarca',
            'callao' => 'Callao',
            'cusco' => 'Cusco',
            'huancavelica' => 'Huancavelica',
            'huanuco' => 'Huánuco',
            'ica' => 'Ica',
            'junin' => 'Junín',
            'la_libertad' => 'La Libertad',
            'lambayeque' => 'Lambayeque',
            'lima' => 'Lima',
            'loreto' => 'Loreto',
            'madre_de_dios' => 'Madre de Dios',
            'moquegua' => 'Moquegua',
            'pasco' => 'Pasco',
            'piura' => 'Piura',
            'puno' => 'Puno',
            'san_martin' => 'San Martín',
            'tacna' => 'Tacna',
            'tumbes' => 'Tumbes',
            'ucayali' => 'Ucayali'
        ];
    }
}
