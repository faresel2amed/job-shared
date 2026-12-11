<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable,HasUuids,SoftDeletes;

    protected $keyType  = "string";

    public $incrementing = false;

    protected $fillable = [
        "name",
        "email",
        "password",
        "role"
    ];

    protected $dates = [
        "deleted_at"
    ];
    protected $hidden = [
        "password",
        "remember_token"
    ];


    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'deleted_at' => 'datetime',
        ];
    }

        protected function resume(){
            return $this->hasMany(Resume::class, "userId", "id");
    }

        public function jobApplication(){
            return $this->hasMany(JobApplication::class, "userId", "id");
    }

        protected function company(){
            return $this->hasOne(Company::class, "ownerId", "id");
    }

}
