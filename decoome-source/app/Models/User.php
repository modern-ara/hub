<?php

namespace App\Models;

//use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Observers\UserObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;

#[ObservedBy([UserObserver::class])]
class User extends Authenticatable implements JWTSubject
//class User extends Authenticatable implements JWTSubject, MustVerifyEmail
{
    use HasRoles;
    use HasApiTokens;
    use HasFactory;
    use Notifiable;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['name', 'email', 'password', 'phone', 'photo', 'verify_level', 'national_code', 'city_name', 'city_id', 'notifications_count', 'rewards', 'subscription_expiry', 'has_subscription', 'unread_messages_count', 'google_id'];

    protected $table = 'users';

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = ['password', 'remember_token'];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ADS

    public function update_ads_count(): void
    {
        $this->ads_count = $this->ads()->count();
        $this->save();
    }

    public function ads()
    {
        return $this->hasMany(\Modules\Listing\App\Models\Ad::class, 'user_id');
    }

    public function awaiting_ads_count()
    {
        return $this->ads()->where('status', '=', 'awaiting')->count();
    }

    public function is_admin()
    {
        return $this->is_admin;
    }

    public function activecode(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ActiveCode::class);
    }

    public function transactions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(transaction::class);
    }

    public function logs(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(log::class);
    }

    public function verify_level()
    {
        return $this->verify_level ?? 'not_verified';
    }

    // BookMarks

    public function userBookmarks()
    {
        return $this->bookmarks()
            ->with('ad')
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function bookmarks()
    {
        return $this->hasMany(\Modules\Listing\App\Models\BookMark::class, 'user_id');
    }

    public function userNotes()
    {
        return $this->notes()
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function notes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\Modules\Listing\App\Models\Note::class);
    }

    public function update_bookmarks_count(): void
    {
        $this->bookmarks_count = $this->bookmarks()->count();
        $this->save();
    }

    public function has_wallet(): int
    {
        $has_wallet = $this->wallet()->count();
        if (!$has_wallet) {
            Wallet::create([
                'user_id' => $this->id,
            ]);
        }

        return true;
    }

    public function wallet(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Wallet::class, 'user_id');
    }

    public function drafts()
    {
        return auth()->user()->ads()->where('status', '!=', 'awaiting')->where('status', '!=', 'published')->where('status', '!=', 'rejected')->get();
    }

    public function shop()
    {
        return $this->hasOne(\Modules\Listing\App\Models\Shop::class);
    }

    public function followedBusinesses()
    {
        return $this->hasMany(\Modules\Business\App\Models\BusinessFollower::class);
    }

    public function tickets(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\Modules\Tickets\App\Models\Ticket::class);
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function getData(string $key, mixed $default = null): mixed
    {
        $record = DB::table('users_extra_data')->where('user_id', $this->id)->first();
        $data = $record ? json_decode($record->data, true) : [];
        return Arr::get($data, $key, $default);
    }

    public function setData(string $key, mixed $value): void
    {
        $record = DB::table('users_extra_data')->where('user_id', $this->id)->first();

        if (!$record) {
            \App\Services\Auth\CreateUserDataService::createUserData($this);
            $record = DB::table('users_extra_data')->where('user_id', $this->id)->first();
        }

        $data = $record ? json_decode($record->data, true) : [];
        $data[$key] = $value;

        DB::table('users_extra_data')->where('user_id', $this->id)->update([
            'data' => json_encode($data)
        ]);
    }

    public function forgetData(string $key): void
    {
        $record = DB::table('users_extra_data')->where('user_id', $this->id)->first();
        if (!$record) return;
        $data = json_decode($record->data, true);
        Arr::forget($data, $key);
        DB::table('users_extra_data')->where('user_id', $this->id)->update([
            'data' => json_encode($data)
        ]);
    }


}
