<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'code_article',
        'categorie_id',
        'region_id',
        'quantite_disponible',
        'seuil_minimum',
        'description',
        'image',
        'statut',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relations
    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function mouvements()
    {
        return $this->hasMany(MouvementStock::class);
    }

    // ✅ Dernier mouvement (relation hasOne latest)
    public function dernierMouvement()
    {
        return $this->hasOne(MouvementStock::class)->latestOfMany();
    }

    /**
     * Calcul automatique du statut (critique/faible/normal)
     */
    public function updateStatut()
    {
        if ($this->seuil_minimum <= 0) {
            $statut = 'normal';
        } else {
            $pourcentage = ($this->quantite_disponible / $this->seuil_minimum) * 100;

            $statut = match (true) {
                $pourcentage <= 25 => 'critique',
                $pourcentage <= 50 => 'faible',
                default => 'normal',
            };
        }

        if ($this->statut !== $statut) {
            $this->statut = $statut;
            static::withoutEvents(function () {
                $this->save();
            });
        }

        if ($this->region && method_exists($this->region, 'updateStatut')) {
            $this->region->updateStatut();
        }

        return $statut;
    }

    // Boot pour déclencher updateStatut automatiquement
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($article) {
            $article->updateStatut();
        });

        static::deleted(function ($article) {
            if ($article->region && method_exists($article->region, 'updateStatut')) {
                $article->region->updateStatut();
            }
        });
    }
}
