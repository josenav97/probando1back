<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Action;
use App\Models\Event;
use Carbon\Carbon;
use App\Models\Carpool;
use App\Models\CarpoolPassenger;
use App\Services\ExpoNotificationService;


class ActionController extends Controller
{
    //
    public function action($event_id, $is_like)
    {
        try {

            if (!$this->is_like(intval($is_like))) {
                return response()->json(['status' => 'error', 'message' => 'is_like must be either 1 or 0.']);
            }
            $now = Carbon::now();
            $user = auth()->user();
            $event = Event::whereId($event_id ?? null)->exists();
            if (!$event) {
                return response()->json(['status' => 'error', 'message' => 'Event not exist.']);
            }
            $action = Action::where(['user_id' => $user->id ?? null, 'event_id' => $event_id ?? null])->first();
            if (is_null($action)) {
                $action = new Action();
                $action->user_id = $user->id;
                $action->event_id = $event_id;
                $action->is_like = $is_like;
                $action->sent_at = $now;
                $action->save();
            } else {
                $action->user_id = $user->id;
                $action->event_id = $event_id;
                $action->is_like = $is_like;
                $action->sent_at = $now;
                $action->save();
            }
            return response()->json(['status' => 'success', 'message' => 'Action updated.', 'data' => $action]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong. ',
            ]);
        }
    }
    public function acceptEvent($event_id, Request $request)
{
    try {
        $now  = Carbon::now();
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'User is not authenticated.',
            ], 401);
        }

        $event = Event::where('status', 1)->find($event_id);
        if (!$event) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Event does not exist.'
            ], 404);
        }

        // ⛔ Ya unido
        $userAlreadyJoined = Action::where([
            'user_id'   => $user->id,
            'event_id'  => $event_id,
            'is_accept' => 1,
        ])->exists();

        if ($userAlreadyJoined) {
            return response()->json([
                'status'  => 'error',
                'message' => 'You have already joined this event.',
            ], 409);
        }

        // 🧮 Aforo global actual (cuenta solo quien está realmente dentro = like+accept)
        $currentParticipants = Action::where([
            'event_id'  => $event_id,
            'is_like'   => 1,
            'is_accept' => 1,
        ])->count();

        // Aforo total aplicable (equipos o normal)
        $maxPeople = $event->computeMaxPeople();

        if ($maxPeople > 0 && $currentParticipants >= $maxPeople) {
            return response()->json([
                'status'  => 'error',
                'message' => 'The group is full, you can search for another one or create a similar one.'
            ], 409);
        }

        // 🔢 Límite de grupos activos por usuario (mantengo tu regla)
        $maxGroup = 15;
        $currentParticipantsList = Action::where([
                'user_id'   => $user->id,
                'is_like'   => 1,
                'is_accept' => 1,
            ])
            ->whereHas('event', function ($q) {
                $q->where('event_end_date_time', '>=', now());
            })
            ->count();

        if ($currentParticipantsList >= $maxGroup) {
            return response()->json([
                'status'  => 'error',
                'message' => 'You have reached the maximum number of groups, leave one to join another plan.'
            ], 409);
        }

        // 🧩 Equipos
        $teamNumber = null;
        if ($event->is_team_event) {
            // Puede llegar como query ?team_number=2 o en body JSON
            $teamNumber = $request->query('team_number', $request->input('team_number'));
            $teamNumber = $teamNumber !== null ? (int)$teamNumber : null;

            if ($teamNumber === null) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Please choose a team.',
                ], 422);
            }

            if ($teamNumber < 1 || $teamNumber > (int)$event->num_teams) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Invalid team_number',
                ], 422);
            }

            // Aforo del equipo (cuenta solo like+accept)
            $teamCount = Action::where([
                    'event_id'     => $event->id,
                    'is_like'      => 1,
                    'is_accept'    => 1,
                    'team_number'  => $teamNumber,
                ])->count();

            if ($teamCount >= (int)$event->team_size) {
                return response()->json([
                    'status'  => 'error',
                    'message' => "Team {$teamNumber} is full",
                ], 422);
            }
        }

        // 🔁 UPSERT de la acción del usuario
        $action = Action::firstOrNew([
            'user_id'  => $user->id,
            'event_id' => $event->id,
        ]);

        // ✅ Juntos: like = 1 y accept = 1
        $action->is_like     = 1;
        $action->is_accept   = 1;
        $action->team_number = $event->is_team_event ? $teamNumber : null;
        $action->sent_at     = $now;
        $action->save();

        // 🔔 Notificación al creador (mantengo tu condición)
        $creator = $event->user;
        if ($creator && $creator->notification_token && $creator->notif_joined_event) {
            ExpoNotificationService::send(
                $creator->notification_token,
                '¡Nuevo participante!',
                $user->fname . ' se ha unido a ' . $event->title
            );
        }

       $eventPayload = $this->loadEventPayload($event->id);

return response()->json([
    'status'       => 'success',
    'message'      => 'Event accepted successfully.',
    'data'         => [
        'action'       => $action,
        'event'        => $eventPayload, // 👈 trae approved_users
    ],
    'team_number'  => $action->team_number,
    'accepted_cnt' => $currentParticipants + 1,
    'max_people'   => $maxPeople,
], 200);

    } catch (\Throwable $th) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong: ' . $th->getMessage()
        ], 500);
    }

        // $now = Carbon::now();
        // $user = auth()->user();
        // $event = Event::whereId($event_id ?? null)->exists();

        // if (!$event) {
        //     return response()->json(['status' => 'error', 'message' => 'Event not exist.']);
        // }
        // $action = Action::where(['user_id' => $user->id ?? null, 'event_id' => $event_id ?? null])->first();
        // // dd($action->is_like);
        // if (is_null($action)) {
        //     $action = new Action();
        //     $action->user_id = $user->id;
        //     $action->event_id = $event_id;
        //     $action->is_like = 0;
        //     $action->is_accept = 1;
        //     $action->sent_at = $now;
        //     $action->save();
        // } else {
        //     $action->is_like = $action->is_like;
        //     $action->is_accept = 1;
        //     $action->sent_at = $now;
        //     $action->save();
        // }
        // return response()->json(['status' => 'success', 'message' => 'Event is accepted.', 'data' => $action]);
    }
    public function rejectEvent($event_id)
{
    try {
        $now  = Carbon::now();
        $user = auth()->user();

        $event = Event::where('status', 1)->find($event_id);
        if (!$event) {
            return response()->json(['status' => 'error', 'message' => 'Event not exist.']);
        }

        $action = Action::where([
            'user_id'  => $user->id ?? null,
            'event_id' => $event_id ?? null
        ])->first();

        if (is_null($action)) {
            // crea registro "vacío" por coherencia con tu lógica previa
            $action = new Action();
            $action->user_id     = $user->id;
            $action->event_id    = $event_id;
            $action->is_like     = 0;
            $action->is_accept   = 0;
            $action->team_number = null; // libera equipo
            $action->sent_at     = $now;
            $action->save();
        } else {
            $action->is_like     = 0;
            $action->is_accept   = 0;
            $action->team_number = null; // libera equipo
            $action->sent_at     = $now;
            $action->save();

            // ❌ Eliminar del carpool si estaba en alguno
            $carpools = Carpool::where('event_id', $event_id)->pluck('id');
            CarpoolPassenger::whereIn('carpool_id', $carpools)
                ->where('user_id', $user->id)
                ->delete();
        }

       $eventPayload = $this->loadEventPayload($event->id);

return response()->json([
    'status'  => 'success',
    'message' => 'Event is not accpeted.',
    'data'    => [
        'action' => $action,
        'event'  => $eventPayload, // 👈 approved_users ya actualizado
    ],
]);


    } catch (\Throwable $th) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong. ',
        ]);
    }
}

    public function exitEvent($event_id)
{
    try {
        $now  = Carbon::now();
        $user = auth()->user();

        $event = Event::where('status', 1)->find($event_id);
        if (!$event) {
            return response()->json(['status' => 'error', 'message' => 'Event not exist.']);
        }

        $action = Action::where([
            'user_id'  => $user->id ?? null,
            'event_id' => $event_id ?? null
        ])->first();

        if (!$action) {
            return response()->json([
                'status'  => 'error',
                'message' => 'No participation record found for this event.'
            ], 404);
        }

        // Salida: ambos a 0 y liberar equipo
        $action->is_like     = 0;
        $action->is_accept   = 0;
        $action->team_number = null;
        $action->sent_at     = $now;
        $action->save();

        // ❌ Eliminar del carpool si estaba en alguno
        $carpools = Carpool::where('event_id', $event_id)->pluck('id');
        CarpoolPassenger::whereIn('carpool_id', $carpools)
            ->where('user_id', $user->id)
            ->delete();

       $eventPayload = $this->loadEventPayload($event->id);

return response()->json([
    'status'  => 'success',
    'message' => 'You have successfully exited the event.',
    'data'    => [
        'event' => $eventPayload, // 👈 actualizado
    ],
]);


    } catch (\Throwable $th) {
        return response()->json([
            'status'  => 'error',
            'message' => 'Something went wrong. ',
        ]);
    }
}

    public function count()
    {
        try {
            $user = auth()->user();
            return response()->json(['status' => 'success', 'data' => ['like' => ['count' => $user->like->count() ?? 0, 'url' => route('api.like.events')], 'dislike' => ['count' => $user->dislike->count() ?? 0, 'url' => route('api.dislike.events')]]]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong.',
            ]);
        }
    }
    private function is_like($val)
    {
        return $val === 0 || $val === 1;
    }
    private function loadEventPayload(int $eventId)
{
    return Event::with([
        'imgs',
        'city',
        // 👇 Solo la info necesaria (id, nombre, foto) de los aprobados
        'approvedUsers:id,fname,lname,profile_pic',
    ])->find($eventId);
}



    public function eventLikeCheck($id)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not authenticated.',
            ], 401);
        }
        $likes = Action::where(['user_id' => $user->id ?? null, 'is_like' => 1, 'event_id' => $id])->with([
        'event.imgs',
        'event.city',
        'event.approvedUsers:id,fname,lname,profile_pic',
    ])->get()->toarray();
        if (empty($likes)) {
            return response()->json([
                'status' => 'error',
                'liked' => false,
                'message' => 'No likes found for this event by the user.',
            ], 404);
        }
        return response()->json([
            'status' => 'success',
            'liked' => true,
            'data' => $likes,
        ]);
    }

    public function like_events()
{
    $user = auth()->user();

    $likes = Action::where('user_id', $user->id)
        ->where('is_like', 1)
        ->where('is_accept', 1)
        ->whereHas('event', function ($query) {
            $query->where('status', 1);
        })
        ->with([
            'event' => function ($q) {
                $q->with([
                    'imgs',
                    'city',
                    'approvedUsers:id,fname,lname,profile_pic',
                ]);
            }
        ])
        ->get()
        ->sortBy(function ($action) {
            return $action->event->event_start_date_time ?? now()->addYears(100);
        })
        ->values()
        ->toArray();

    return response()->json([
        'status' => 'success',
        'data'   => $likes,
    ]);
}


    public function dislike_events()
    {
        $user = auth()->user();
        $likes = Action::where(['user_id' => $user->id ?? null, 'is_like' => 0])->with('event.imgs', 'event.city')
            // ->whereDoesntHave('event', function ($query) use ($currentDate) {
            //     $query->where('event_start_date_time', '>=',$currentDate);
            // })
            ->get()->toarray();
        return response()->json([
            'status' => 'success',
            'data' => $likes,
        ]);
    }

    public function remove($event_id)
    {
        try {
            $user = auth()->user();
            $action = Action::where(['user_id' => $user->id ?? null, 'event_id' => $event_id ?? null])->first();
            if (is_null($action)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data not exist.',
                ]);
            }
            $action->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Data deleted successfuly.',
            ]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong.',
            ]);
        }
    }
}
