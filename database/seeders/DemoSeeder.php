<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(42); // montos "aleatorios" pero iguales en cada ejecución

        // Si ya existe el usuario demo se borra (las llaves foráneas eliminan sus datos en cascada)
        User::where('email', 'demo@finanzas.test')->delete();

        $user = User::create([
            'name' => 'Usuario Demo',
            'email' => 'demo@finanzas.test',
            'password' => Hash::make('password'),
            'moneda' => 'MXN',
            'zona_horaria' => 'America/Mexico_City',
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $zona = $user->zona_horaria;
        $hoy = now($zona);

        // Categorías
        $cats = [];
        $definicion = [
            ['Alimentación', 'gasto'], ['Transporte', 'gasto'], ['Vivienda', 'gasto'],
            ['Entretenimiento', 'gasto'], ['Salud', 'gasto'],
            ['Salario', 'ingreso'], ['Freelance', 'ingreso'],
        ];
        foreach ($definicion as [$nombre, $tipo]) {
            $cats[$nombre] = $user->categorias()->create(['nombre' => $nombre, 'tipo' => $tipo]);
        }

        // Transacciones de los últimos 6 meses
        for ($i = 5; $i >= 0; $i--) {
            $base = $hoy->copy()->startOfMonth()->subMonthsNoOverflow($i);
            $ultimoDia = $i === 0 ? $hoy->day : $base->daysInMonth;

            $this->mov($user, $base, $ultimoDia, $cats['Salario'], 1, 18000, 'Pago de nómina');
            $this->mov($user, $base, $ultimoDia, $cats['Vivienda'], 3, 5000, 'Renta');

            if ($i % 2 === 0) {
                $this->mov($user, $base, $ultimoDia, $cats['Freelance'], 12, mt_rand(2000, 5000), 'Proyecto freelance');
            }

            foreach ([5, 11, 18, 25] as $dia) {
                $this->mov($user, $base, $ultimoDia, $cats['Alimentación'], $dia, mt_rand(450, 1100), 'Despensa');
            }
            foreach ([7, 15, 24] as $dia) {
                $this->mov($user, $base, $ultimoDia, $cats['Transporte'], $dia, mt_rand(150, 450), 'Transporte');
            }
            foreach ([9, 21] as $dia) {
                $this->mov($user, $base, $ultimoDia, $cats['Entretenimiento'], $dia, mt_rand(200, 700), 'Salida');
            }
            if ($i % 3 === 0) {
                $this->mov($user, $base, $ultimoDia, $cats['Salud'], 14, mt_rand(300, 900), 'Consulta');
            }
        }

        // Presupuestos del mes actual
        foreach (['Alimentación' => 3500, 'Transporte' => 1200, 'Entretenimiento' => 800] as $nombre => $limite) {
            $user->presupuestos()->create([
                'categoria_id' => $cats[$nombre]->id,
                'monto_limite' => $limite,
                'mes' => $hoy->month,
                'anio' => $hoy->year,
            ]);
        }

        // Metas de ahorro con abonos: [monto, meses atrás]
        $metas = [
            ['Fondo de emergencia', 30000, 8, [[3000, 4], [2500, 3], [3500, 2], [2000, 1]]],
            ['Viaje', 12000, 5, [[1500, 2], [1000, 1]]],
            ['Compra de equipo', 15000, 3, [[4000, 3], [4500, 2], [3000, 1], [3500, 0]]],
        ];
        foreach ($metas as [$nombre, $objetivo, $mesesLimite, $abonos]) {
            $meta = $user->metasAhorro()->create([
                'nombre' => $nombre,
                'monto_objetivo' => $objetivo,
                'fecha_limite' => $hoy->copy()->addMonths($mesesLimite)->toDateString(),
            ]);

            foreach ($abonos as [$monto, $atras]) {
                $meta->abonos()->create([
                    'monto' => $monto,
                    'fecha' => $hoy->copy()->subMonthsNoOverflow($atras)->toDateString(),
                    'nota' => 'Abono mensual',
                ]);
            }
        }
    }

    private function mov(User $user, Carbon $base, int $ultimoDia, Categoria $cat, int $dia, float $monto, ?string $desc = null): void
    {
        if ($dia > $ultimoDia) {
            return; // no crea movimientos en días que aún no llegan
        }

        $user->transacciones()->create([
            'categoria_id' => $cat->id,
            'tipo' => $cat->tipo,
            'monto' => $monto,
            'fecha' => $base->copy()->day($dia)->setTime(mt_rand(8, 21), mt_rand(0, 59))->utc(),
            'descripcion' => $desc,
        ]);
    }
}