<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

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
        'phone',
        'password',
        'profile_pic',
        'location_id',
        'age',
        'terms_condition',
        'verification',
        'status',
        'is_delete',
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

    public function like()
    {
        return $this->hasMany(Action::class)->where('is_like', 1);
    }

    public function dislike()
    {
        return $this->hasMany(Action::class)->where('is_like', 0);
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

    public function location()
    {
        return $this->belongsTo(City::class);
    }
}
