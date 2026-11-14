<?php

namespace Database\Factories;

use App\Models\Contrato;
use App\Models\Vehiculo;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContratoFactory extends Factory
{
    protected $model = Contrato::class;

    public function definition(): array
    {
        $tipo = $this->faker->randomElement([
            'Mensual',
            'Por trabajo',
        ]);

        $inicio = now()->addDays(
            $this->faker->numberBetween(1, 30)
        );

        if ($tipo === 'Mensual') {
            $fin = $inicio->copy()->addMonth();
        } else {
            $fin = $inicio->copy()->addDays(
                $this->faker->numberBetween(1, 15)
            );
        }

        return [
            'nombre_empresa' => $this->faker->company(),

            'tipo_renta' => $tipo,

            'vehiculo_id' => Vehiculo::factory(),

            'usuario_id' => null,

            'fecha_inicio' => $inicio->toDateString(),

            'fecha_fin' => $fin->toDateString(),

            'monto' => $this->faker->randomFloat(
                2,
                10000,
                150000
            ),

            'estado' => $this->faker->randomElement([
                'Pendiente',
                'Activa',
                'Finalizada',
            ]),
        ];
    }
}