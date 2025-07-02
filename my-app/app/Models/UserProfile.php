<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $connection = 'profiles_db';

    /** @use HasFactory<\Database\Factories\UserProfileFactory> */
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->setConnection('sqlite')->belongsTo(User::class);
    }
}
