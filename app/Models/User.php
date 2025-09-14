<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Carbon;
use App\Notifications\CustomResetPassword;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
    'fname',
    'lname',
    'email',
    'email_verified_at',
    'password_reset_token',
    'phone',
    'password',
    'profile_pic',
    'location_id',
    'age',
    'terms_condition',
    'status',
    'verification',
    'notification_token',
    'notif_joined_event',
    'notif_chat_message',
    'notif_carpool',
];


    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];



    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'location_id', 'id');
    }

    public function like()
    {
        return $this->hasMany(Action::class)->where('is_like', 1);
    }

    public function dislike()
    {
        return $this->hasMany(Action::class)->where('is_like', 0);
    }
    
    public function joinedEvents()
{
    return $this->belongsToMany(Event::class, 'actions', 'user_id', 'event_id')
        ->withPivot(['is_accept', 'is_like'])
        ->withTimestamps();
}


    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function activeSubscriptions()
    {
        return $this->hasMany(Subscription::class)->where('status', 'active')
            ->Where(function ($query) {
                $query->orWhere('is_lifetime', 1)
                    ->orWhere('end_date', '>', Carbon::now());
            });
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    
    public function sendPasswordResetNotification($token)
    {
    $this->notify(new CustomResetPassword($token));
    }
}
