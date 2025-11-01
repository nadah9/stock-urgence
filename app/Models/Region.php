<?php
// app/Models/Region.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'code',
        'zone',
        'statut',
        'total_unites',
        'alertes'
    ];

    // Relation avec les articles
    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    // Calcul automatique du statut basé sur les articles
    public function getStatutAttribute()
    {
        $articlesEnUrgence = $this->articles()->where('statut', 'critique')->count();
        $articlesEnAlerte = $this->articles()->where('statut', 'faible')->count();

        if ($articlesEnUrgence > 0) {
            return 'urgence';
        } elseif ($articlesEnAlerte > 0) {
            return 'alerte';
        }

        return 'normal';
    }

    // Calcul du nombre total d'unités
    public function getTotalUnitesAttribute()
    {
        return $this->articles()->sum('quantite_disponible');
    }

    // Calcul du nombre d'alertes
    public function getAlertesAttribute()
    {
        return $this->articles()->whereIn('statut', ['faible', 'critique'])->count();
    }

    // Mise à jour automatique du statut
    public function updateStatut()
    {
        $critiques = $this->articles()->where('statut', 'critique')->count();
        $faibles = $this->articles()->where('statut', 'faible')->count();

        if ($critiques > 0) {
            $statut = 'urgence';
        } elseif ($faibles > 0) {
            $statut = 'alerte';
        } else {
            $statut = 'normal';
        }

        $this->update([
            'statut' => $statut,
            'total_unites' => $this->articles()->sum('quantite_disponible'),
            'alertes' => $this->articles()->whereIn('statut', ['faible', 'critique'])->count()
        ]);
    }
}
