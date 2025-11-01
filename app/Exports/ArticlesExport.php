<?php

namespace App\Exports;

use App\Models\Article;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Support\Collection;

class ArticlesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $query;
    protected $regionNom;

    public function __construct($query, $regionNom = null)
    {
        $this->query = $query;
        $this->regionNom = $regionNom;
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        return $this->query->with(['categorie', 'region', 'dernierMouvement.user'])->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'NOM DE L\'ARTICLE',
            'CODE ARTICLE',
            'CATÉGORIE',
            'RÉGION',
            'QUANTITÉ DISPONIBLE',
            'SEUIL MINIMUM',
            'STATUT STOCK',
            'DERNIER MOUVEMENT',
            'TYPE MOUVEMENT',
            'UTILISATEUR',
            'DATE MOUVEMENT',
            'DESCRIPTION',
            'DATE CRÉATION',
            'DATE MODIFICATION'
        ];
    }

    /**
     * @param mixed $article
     * @return array
     */
    public function map($article): array
    {
        $statutStock = match($article->statut) {
            'normal' => 'STOCK NORMAL',
            'faible' => 'STOCK FAIBLE',
            'critique' => 'STOCK CRITIQUE',
            default => 'INCONNU'
        };

        $dernierMouvement = $article->dernierMouvement;

        return [
            $article->nom,
            $article->code_article,
            $article->categorie->nom ?? '-',
            $article->region->nom ?? '-',
            $article->quantite_disponible,
            $article->seuil_minimum,
            $statutStock,
            $dernierMouvement ? ($dernierMouvement->type === 'entree' ? 'Entrée' : 'Sortie') : 'Aucun mouvement',
            $dernierMouvement ? strtoupper($dernierMouvement->type) : '-',
            $dernierMouvement && $dernierMouvement->user ? $dernierMouvement->user->name : '-',
            $dernierMouvement ? $dernierMouvement->created_at->format('d/m/Y H:i:s') : '-',
            $article->description ?? '-',
            $article->created_at->format('d/m/Y H:i:s'),
            $article->updated_at->format('d/m/Y H:i:s')
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style pour l'en-tête
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 12,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0d6efd'],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }
}
