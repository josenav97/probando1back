<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Action;
use App\Models\User;

class RemoveBotsFromEvent344Seeder extends Seeder
{
    public function run(): void
    {
        // Buscar IDs de bots
        $botIds = User::where('email', 'LIKE', '%@activit1.me')->pluck('id');

        // Buscar hasta 7 acciones de bots en el evento 344
        $botsInEvent = Action::where('event_id', 344)
                             ->whereIn('user_id', $botIds)
                             ->take(7)
                             ->get();

        foreach ($botsInEvent as $action) {
            $action->delete();
            echo "🗑️ Bot ID {$action->user_id} eliminado del evento 344\n";
        }

        echo "✅ Eliminados {$botsInEvent->count()} bots del evento 344\n";
    }
}
