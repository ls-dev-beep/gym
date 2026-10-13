<?php

namespace App\Console\Commands;

use App\Models\Membresia;
use Illuminate\Console\Command;

class MarcarMembresiasVencidas extends Command
{
    protected $signature = 'membresias:marcar-vencidas';

    protected $description = 'Marca como vencidas las membresías activas cuya fecha de fin ya pasó';

    public function handle(): int
    {
        $total = Membresia::where('estado', 'activa')
            ->whereDate('fecha_fin', '<', today())
            ->update(['estado' => 'vencida']);

        $this->info("Membresías marcadas como vencidas: {$total}");

        return self::SUCCESS;
    }
}
