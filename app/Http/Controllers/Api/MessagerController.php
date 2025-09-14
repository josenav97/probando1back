<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MessageRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Events\Messenger;
use App\Events\SendMessageEvent;
use App\Models\Message;
use App\Models\Action;
use App\Models\Event;
use App\Models\User;
use App\Models\MessageFile;
use App\Models\Subscription;
use App\Models\AcceptedUser;
use DB;
use Illuminate\Support\Facades\Log;
use App\Services\ExpoNotificationService;
use App\Models\LastRead;


class MessagerController extends Controller
{
    public function send_message(MessageRequest $request)
    {
        try {

            //code...
            $sender = auth()->user();
            $subscriptions = auth()->user()->activeSubscriptions;
            Log::info($subscriptions);
            if (!count($subscriptions) > 0) {
                $chatUser = Message::where('sender_id', $sender->id)->distinct('receiver_id')->pluck('receiver_id');
                $chatCount = $chatUser->count();
                if ($chatCount > 500) {
                    if (!in_array($request->receiver_id, $chatUser->toarray())) {
                        return response()->json([
                            'status' => 'error',
                            'message' => "Subscribe!",
                        ]);
                    }
                }
                # code...
            }
            if ($sender->id == $request->receiver_id) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Sender & Receiver can't be same.",
                ]);
            }
            $data = $request->validated();
            $data['message_text'] = strip_tags($data['message_text']);
            if ($request->receiver_id) {
                $is_valid = $this->is_valid($request->event_id, $sender->id, $request->receiver_id);
                $data['is_group'] = false;
            } else {
                $is_valid = $this->re_is_valid($request->event_id, $sender->id);
                $data['is_group'] = true;
            }
            if (!$is_valid) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You need to both like and accept this event before you can start chatting.',
                ]);
            }
            // dd($data['is_group']);
            $return = [];
            $path = [];
            $currentDateTime = Carbon::now();
            $data['sender_id'] = $sender->id;
            $data['sent_at'] = $currentDateTime;
            $messsage = Message::create($data);
            foreach ($request->file('files') ?? [] as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('shared/file'), $fileName);
                $fileModel = new MessageFile();
                $path[] = $fileModel->file_path = '/shared/file/' . $fileName; // Adjust the path as needed
                $fileModel->message_id    = $messsage->id; // Adjust the path as needed
                $fileModel->save();
            }
            // broadcast(new SendMessageEvent($data['sender_id'], $data['receiver_id'], $data['message_text'],$path))->toOthers();
            $return['message'] = $messsage['message_text'];
            $return['file_path'] = $path;
            $return['sent_at'] = $messsage['sent_at'];
          // 🔔 Notificar a todos los participantes (excepto el remitente) si es grupo
if ($data['is_group'] && isset($data['event_id'])) {
    $event = Event::with('users')->find($data['event_id']);


    $senderName = $sender->fname;

    // Prepara un preview recortado del mensaje
    $messagePreview = strlen($data['message_text']) > 100
    ? substr($data['message_text'], 0, 100) . '...'
    : $data['message_text'];

foreach ($event->users as $participant) {
    Log::info('🎯 Evaluando participante', [
        'id' => $participant->id,
        'notif_chat_message' => $participant->notif_chat_message,
        'token' => $participant->notification_token,
        'accept' => $participant->pivot->is_accept,
        'like' => $participant->pivot->is_like,
        'auth_id' => auth()->id(),
        'es_el_mismo_que_envia' => $participant->id === auth()->id(),
    ]);

    if (
        $participant->pivot->is_accept == 1 &&
        $participant->pivot->is_like == 1 &&
        $participant->id !== auth()->id() &&
        $participant->notification_token &&
        $participant->notif_chat_message
    ) {
        Log::info("✅ Enviando notificación a usuario {$participant->id}");

        ExpoNotificationService::send(
            $participant->notification_token,
            '💬 ' . $sender->fname . ' en "' . $event->title . '"',
            $messagePreview
        );
    } else {
        Log::info("⛔ No se envía push a {$participant->id} | Motivo: ", [
            'accept' => $participant->pivot->is_accept,
            'like' => $participant->pivot->is_like,
            'es_el_mismo' => $participant->id === auth()->id(),
            'notif_token' => $participant->notification_token,
            'notif_chat_enabled' => $participant->notif_chat_message,
        ]);
    }
}
}



            return response()->json(['status' => 'success', 'data' => $return, 'message' => 'message sent successfuly.']);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage(),
            ]);
            //throw $th;
        }
    }

    public function eventChatUser(int $eventId)
    {
        // Fetch the event by ID
        $event = Event::find($eventId);

        if (!$event) {
            return response()->json([
                'status' => 'error',
                'message' => 'Event not found.'
            ], 404);
        }

        // Fetch the associated users for the event
        $users = Action::where('event_id', $eventId)->where('is_like', 1)->where('is_accept', 1)
            ->with('user')
            ->get();

        // Prepare the final response
        return response()->json([
            'status' => 'success',
            'data' => [
                'event' => $event,
                'users' => $users
            ],
            'message' => 'User list.'
        ]);
    }

    public function load_message(int $sender_id, int $event_id)
    {
        try {
            $receiver_id = auth()->user()->id;
            $messsages = Message::where(function ($query) use ($sender_id, $receiver_id, $event_id) {
                $query->where('sender_id', $sender_id)
                    ->where('receiver_id', $receiver_id)
                    ->where('event_id', $event_id)
                    ->where('is_group', false);
            })
                ->orWhere(function ($query) use ($sender_id, $receiver_id, $event_id) {
                    $query->where('sender_id', $receiver_id)
                        ->where('receiver_id', $sender_id)
                        ->where('event_id', $event_id)
                        ->where('is_group', false);
                })
                ->with('file_path', 'sender', 'receiver')
                ->orderBy('sent_at')
                ->get()
                ->toArray();
            // $messsages = Message::where(['sender_id'=>$sender_id,'receiver_id'=>$receiver_id])->with('file_path')->get()->toarray();
            return response()->json(['status' => 'success', 'data' => $messsages, 'message' => false]);
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
    public function group_load_message(int $event_id)
    {
        try {
            $receiver_id = auth()->user()->id;

            $messages = Message::where('event_id', $event_id)
                ->where('is_group', true)
                ->whereExists(function ($query) use ($receiver_id, $event_id) {
                    $query->select(DB::raw(1))
                        ->from('actions')
                        ->where('event_id', $event_id)
                        ->where('user_id', $receiver_id);
                })
                ->with(['file_path', 'sender', 'receiver'])
                ->orderBy('sent_at')
                ->get()
                ->toArray();

            return response()->json(['status' => 'success', 'data' => $messages, 'message' => false]);
        } catch (\Throwable $th) {
            //throw $th;
            return $th->getMessage();
        }
    }
    public function markLastRead(Request $request)
{
    $request->validate([
        'event_id' => 'required|integer|exists:events,id',
        'message_id' => 'required|integer|exists:messages,id',
    ]);

    $user = auth()->user();

    LastRead::updateOrCreate(
        ['user_id' => $user->id, 'event_id' => $request->event_id],
        ['message_id' => $request->message_id, 'read_at' => now()]
    );

    return response()->json(['status' => 'success']);
}
public function getLastRead($event_id)
{
    $user = auth()->user();

    $lastRead = LastRead::where('user_id', $user->id)
        ->where('event_id', $event_id)
        ->first();

    return response()->json([
        'status' => 'success',
        'data' => $lastRead
    ]);
}

    
     public function eventDeleteChatUser(int $eventId, int $userId)
    {
        // dd($eventId, $userId);
        // Fetch the event by ID
        $event = Event::find($eventId);

        if (!$event) {
            return response()->json([
                'status' => 'error',
                'message' => 'Event not found.'
            ], 203);
        }

        // Fetch the associated users for the event
        $users = Action::where('event_id', $eventId)
            ->where('is_like', 1)
            ->where('is_accept', 1)
            ->where('user_id', $userId)
            ->get();

        if ($users->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Event User not found.'
            ], 203);
        }

        // Update the action if the user exists
        Action::where('event_id', $eventId)
            ->where('user_id', $userId)
            ->update([
                'is_like' => 0,
                'is_accept' => 0
            ]);

        // Prepare the final response
        return response()->json([
            'status' => 'success',
            'message' => 'User deleted successfully.'
        ]);
    }


    public function accept(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'event_id' => 'required|integer',
                'user_id' => 'required|integer',
                'is_accept' => 'required|in:0,1',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
            }
            $data = $validator->validated();
            $user = auth()->user();
            // dd($user->id);
            $event = Event::where(['user_id' => $user->id, 'id' => $request->event_id])->where('status', 1)->first();

            if (is_null($event)) {
                return response()->json(['ststus' => 'error', 'message' => 'Event not found.']);
            }
            $accepted = AcceptedUser::where([
                'event_id' => $data['event_id'],
                'user_id' => $data['user_id'],
            ])->first();

            if ($accepted) {
                $accepted->event_id = $data['event_id'];
                $accepted->user_id = $data['user_id'];
                $accepted->is_accept = $data['is_accept'];
                $accepted->save();
            } else {
                // Otherwise, create a new record
                $accepted = new AcceptedUser();
                $accepted->event_id = $data['event_id'];
                $accepted->user_id = $data['user_id'];
                $accepted->is_accept = $data['is_accept'];
                $accepted->save();
            }

            return response()->json(['status' => 'success', 'data' => $accepted, 'message' => 'User accepted.']);
            //code...
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong.',
            ]);
        }
    }

    public function seen_message(int $user_id, int $event_id)
    {
        $auth = auth()->user();
        $messsages = Message::where(['sender_id' => $user_id, 'receiver_id' => $auth->id, 'event_id' => $event_id])->where('seen', '!=', 1)->update(['seen' => 1]);

        return response()->json(['status' => 'success', 'message' => false]);
    }

    public function event_users(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'event_id' => 'required|integer',
                'is_like' => 'required|in:0,1',
                'is_accept' => 'required|in:0,1',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'message' => $validator->errors()], 422);
            }
            $users = Action::where(['event_id' => $request->event_id, 'is_like' => $request->is_like, 'is_accept' => $request->accepted])->pluck('user_id');

            $users = User::with('city')->whereIn('id', $users)->get();

            $data['users'] = $users;
            $data['event'] = Event::with('user')->find($request->event_id);

            //code...
            return response()->json(['status' => 'success', 'data' => $data, 'message' => 'User list.']);
            //code...
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong.',
            ]);
        }
    }

    private function is_valid($event_id, $sender_id, $receiver_id)
    {
        // $event = Event::with('user')->whereId($event_id)->first();
        $event = Event::find($event_id);
        $ev_user = $event->user;
        if ($event) {
            $sender = Action::where(['event_id' => $event_id, 'user_id' => $sender_id, 'is_like' => 1, 'is_accept' => 1])->exists();
            $receiver = Action::where(['event_id' => $event_id, 'user_id' => $receiver_id, 'is_like' => 1, 'is_accept' => 1])->exists();

            if ($ev_user->id == $sender_id || $ev_user->id == $receiver_id) {
                if (($ev_user->id == $sender_id && $sender) || ($ev_user->id == $receiver_id && $receiver)) {
                    return true;
                }
            } else {
                if ($sender && $receiver) {
                    return true;
                }
            }
            // if ($ev_user->id = $sender_id || $ev_user->id = $receiver_id) {
            //     if ($ev_user->id = $sender_id) {
            //         if ($sender) {
            //             return true;
            //         }
            //     }
            //     if ($ev_user->id = $receiver_id) {
            //         if ($receiver) {
            //             return true;
            //         }
            //     }
            // } else {
            //     # code...
            //     if ($sender && $receiver) {
            //         return true;
            //     } else {
            //         return false;
            //     }
            // }
            # code...
        }
        return false;
    }
    private function re_is_valid($event_id, $sender_id)
{
    $event = Event::find($event_id);
    if (!$event) return false;

    $sender = Action::where([
        'event_id' => $event_id,
        'user_id' => $sender_id,
        'is_like' => 1,
        'is_accept' => 1
    ])->exists();

    // ⚠️ No usamos $event->user->id porque puede ser null
    if ($event->user_id == $sender_id || $event->user_id == 0) {
        return $sender; // Si es el creador, solo necesita estar aceptado
    }

    return $sender; // Si no es el creador, igualmente necesita estar aceptado
}


    public function eventMaxuser(int $event_id)
    {
        try {
            // Define the maximum allowed participants
            $maxParticipants = 3;

            // Count how many users have already joined the event
            $currentParticipants = Action::where([
                'event_id' => $event_id,
                'is_like' => 1,
                'is_accept' => 1
            ])->count();

            // Check if the user has already joined the event
            $userAlreadyJoined = Action::where([
                'event_id' => $event_id,
                'is_like' => 1,
                'is_accept' => 1
            ])->exists();

            // If the user is trying to join and the event is full
            if ($currentParticipants >= $maxParticipants) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'The group is full, you can search for another one or create a similar one.',
                ]);
            }

            // If the user has already joined the event
            if ($userAlreadyJoined) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You have already joined this event.',
                ]);
            }

            // If there is space, allow the user to join
            // You can add logic here to update the Action table and allow the user to join
            // For example, setting 'is_accept' to 1 and 'is_like' to 1.

            return response()->json([
                'status' => 'success',
                'message' => 'You can join this event.',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong.',
            ]);
        }
    }
}
