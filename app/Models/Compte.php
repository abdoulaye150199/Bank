<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Models\Enums\TypeCompte;
use App\Models\Enums\StatutCompte;
use App\Models\Client;

/**
 * @property string $id
 * @property string $numeroCompte
 * @property string $titulaireCompte
 * @property TypeCompte $typeCompte
 * @property string $solde
 * @property \Illuminate\Support\Carbon $dateCreation
 * @property StatutCompte $statutCompte
 * @property string $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Database\Factories\CompteFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Compte newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Compte newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Compte query()
 * @method static \Illuminate\Database\Eloquent\Builder|Compte whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Compte whereDateCreation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Compte whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Compte whereNumeroCompte($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Compte whereSolde($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Compte whereStatutCompte($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Compte whereTitulaireCompte($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Compte whereTypeCompte($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Compte whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Compte whereUserId($value)
 * @mixin \Eloquent
 */
class Compte extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'numeroCompte',
        'titulaireCompte',
        'typeCompte',
        'solde',
        'dateCreation',
        'statutCompte',
        'client_id'
    ];

    protected $casts = [
        'solde' => 'decimal:2',
        'dateCreation' => 'datetime',
        'typeCompte' => TypeCompte::class,
        'statutCompte' => StatutCompte::class
    ];

    /**
     * Get the client that owns the compte
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Generate a unique account number
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($compte) {
            $compte->numeroCompte = 'SN' . date('Y') . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
        });
    }
}
