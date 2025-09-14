<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\User;
use App\Models\Action;
use Carbon\Carbon;

class AssignBotsToEventsSeeder extends Seeder
{
    public function run(): void
    {
        // Todos los eventos de Kununurra
        $events = Event::where('location_id', 223)->get();

        // Todos los bots con @activit1.me
        $bots = User::where('email', 'LIKE', '%@activit1.me')->get();

        foreach ($events as $event) {
            $currentCount = Action::where('event_id', $event->id)
                                  ->where('is_accept', 1)
                                  ->count();

            $max = $event->max_people ?? 20;
            if ($currentCount >= $max) continue;

            // Cantidad realista base (30–75%)
            $minBots = intval($max * 0.3);
            $maxBots = intval($max * 0.75);
            $baseCount = rand($minBots, $maxBots);

            // Añadir 4 extra a todos
            $targetTotal = $baseCount + 4;

            // Si es el evento especial (344), añadir 21 más
            if ($event->id == 344) {
                $targetTotal += 21;
            }

            // Cuántos bots realmente necesitamos añadir
            $botsToAdd = $targetTotal - $currentCount;

            if ($botsToAdd <= 0) continue;

            // Filtrar bots que no estén ya en este evento
            $alreadyJoined = Action::where('event_id', $event->id)->pluck('user_id')->toArray();
            $availableBots = $bots->whereNotIn('id', $alreadyJoined)->shuffle()->take($botsToAdd);

            foreach ($availableBots as $bot) {
                Action::create([
                    'user_id' => $bot->id,
                    'event_id' => $event->id,
                    'is_like' => 1,
                    'is_accept' => 1,
                    'sent_at' => Carbon::now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            echo "✅ Añadidos {$availableBots->count()} bots al evento {$event->id}\n";
        }
    }
}
