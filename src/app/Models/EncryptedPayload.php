<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EncryptedPayload extends Model
{
    protected $fillable = [
        'user_id',
        'evidence_id',
        'ciphertext',
        'sha256',
        'ip',
        'user_agent',
    ];
}
