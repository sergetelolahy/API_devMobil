<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pret extends Model
{
    use HasFactory;
    protected $table = "pret_bancaire";
    protected $fillable = [
        'n_compte',
        'nom_client',
        'nom_banque',
        'montant',
        'date_pret',
        'taux_pret',
    ];

    public function getMontantAPayerAttribute()
    {
        // taux_pret est stocké en pourcentage (ex: 5 pour 5%)
        return round($this->montant * (1 + $this->taux_pret / 100), 2);
    }

    /**
     * Ajoute automatiquement l'attribut 'montant_a_payer' à la sérialisation JSON
     *
     * @var array
     */
    protected $appends = ['montant_a_payer'];


}
