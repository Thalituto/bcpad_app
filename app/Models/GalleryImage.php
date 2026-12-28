<?php

namespace App\Models;

use App\Observers\GalleryImageObserver;
use Database\Factories\GalleryImageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Throwable;

#[Fillable(['title', 'description', 'image', 'category', 'position', 'is_active', 'is_featured'])]
#[ObservedBy([GalleryImageObserver::class])]
class GalleryImage extends Model
{
    /** @use HasFactory<GalleryImageFactory> */
    use HasFactory;

    /**
     * Catégories de la galerie (clé => libellé).
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'ponts' => 'Ponts et routes',
        'ecoles' => 'Écoles',
        'sante' => 'Centres de santé',
        'batiments' => 'Autres bâtiments',
        'eau' => 'Eau et assainissement',
        'mobilier' => 'Équipements mobiliers',
    ];

    /**
     * Photos historiques de la galerie, utilisées tant que la table est vide.
     *
     * @var array<int, array<string, mixed>>
     */
    public const GALLERY_DEFAULTS = [
        [
            'title' => 'Pont de Luozi, cité de Luozi (Mini-plan)',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Ponts/luozi2.jpg',
            'category' => 'ponts',
            'position' => 1,
            'is_featured' => false,
        ],
        [
            'title' => 'Pont Ndundji, axe Muanda / Gouvernorat du Kongo-Central',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Ponts/PontNDUNDJI.jpg',
            'category' => 'ponts',
            'position' => 2,
            'is_featured' => false,
        ],
        [
            'title' => 'Pont Lubuzi II, axe Tshela – Sumbi',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Ponts/PontLubuziII.jpg',
            'category' => 'ponts',
            'position' => 3,
            'is_featured' => false,
        ],
        [
            'title' => 'Pont Ndada, Songololo',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Ponts/PontNdada.jpg',
            'category' => 'ponts',
            'position' => 4,
            'is_featured' => false,
        ],
        [
            'title' => 'Ouverture d\'une piste rurale, Luozi',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/route1.jpg',
            'category' => 'ponts',
            'position' => 5,
            'is_featured' => false,
        ],
        [
            'title' => 'Réhabilitation des pistes rurales, axe Luozi – Mbanza-Ngoyo',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/route.jpg',
            'category' => 'ponts',
            'position' => 6,
            'is_featured' => false,
        ],
        [
            'title' => 'École primaire de Madimba (BCECO)',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Ecoles/EP Madimba, BCECO.jpg',
            'category' => 'ecoles',
            'position' => 7,
            'is_featured' => false,
        ],
        [
            'title' => 'Latrines de l\'école primaire de Madimba',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Ecoles/Latrines, EP Madimba.jpg',
            'category' => 'ecoles',
            'position' => 8,
            'is_featured' => false,
        ],
        [
            'title' => 'Institut technique et social (ITS 2), Luozi',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Ecoles/ITS 2 Luo.jpg',
            'category' => 'ecoles',
            'position' => 9,
            'is_featured' => false,
        ],
        [
            'title' => 'École primaire alternative de Nkebani',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Ecoles/EPA Nkebani.jpg',
            'category' => 'ecoles',
            'position' => 10,
            'is_featured' => false,
        ],
        [
            'title' => 'Institut Mawanda',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Ecoles/Institut MAWANDA.jpg',
            'category' => 'ecoles',
            'position' => 11,
            'is_featured' => false,
        ],
        [
            'title' => 'Institut technique pédagogique de Lubau, Mbanza-Ngoyo',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Ecoles/ITP Lubau Mbanza-Ngoy.jpg',
            'category' => 'ecoles',
            'position' => 12,
            'is_featured' => false,
        ],
        [
            'title' => 'Centre de santé de l\'Athénée',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/HGR/C.S. Athénée.jpg',
            'category' => 'sante',
            'position' => 13,
            'is_featured' => false,
        ],
        [
            'title' => 'Centre de santé de Monga — perspectives',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/HGR/Cs Monga, perspectives.jpg',
            'category' => 'sante',
            'position' => 14,
            'is_featured' => false,
        ],
        [
            'title' => 'Latrines du centre de santé de Monga',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/HGR/Latrines CS Monga.jpg',
            'category' => 'sante',
            'position' => 15,
            'is_featured' => false,
        ],
        [
            'title' => 'Centre de santé de Luozi',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/HGR/luozi.png',
            'category' => 'sante',
            'position' => 16,
            'is_featured' => false,
        ],
        [
            'title' => 'Centre de santé de Luozi — vue extérieure',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/HGR/luozi2.jpg',
            'category' => 'sante',
            'position' => 17,
            'is_featured' => false,
        ],
        [
            'title' => 'Centre de santé de Nganda Diz',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/HGR/C.S NGANDA DIZ.jpg',
            'category' => 'sante',
            'position' => 18,
            'is_featured' => false,
        ],
        [
            'title' => 'Bâtiments du BCPAD',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Autresbat/Bâtiments BCPAD.JPG',
            'category' => 'batiments',
            'position' => 19,
            'is_featured' => false,
        ],
        [
            'title' => 'Dépôt du BCPAD',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Autresbat/depot.jpg',
            'category' => 'batiments',
            'position' => 20,
            'is_featured' => false,
        ],
        [
            'title' => 'Bâtiment de Gothia',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Autresbat/gothia.jpg',
            'category' => 'batiments',
            'position' => 21,
            'is_featured' => false,
        ],
        [
            'title' => 'Bâtiment de Gothia — autre vue',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Autresbat/gothia1.jpg',
            'category' => 'batiments',
            'position' => 22,
            'is_featured' => false,
        ],
        [
            'title' => 'Bureau du Synode',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Autresbat/bureausynode.jpg',
            'category' => 'batiments',
            'position' => 23,
            'is_featured' => false,
        ],
        [
            'title' => 'Forage d\'eau potable',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Forage/forage.jpg',
            'category' => 'eau',
            'position' => 24,
            'is_featured' => false,
        ],
        [
            'title' => 'Bloc de douches et latrines',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Forage/Douches et latrines.jpg',
            'category' => 'eau',
            'position' => 25,
            'is_featured' => false,
        ],
        [
            'title' => 'Douches et latrines',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Forage/Doucheslatrine.jpg',
            'category' => 'eau',
            'position' => 26,
            'is_featured' => false,
        ],
        [
            'title' => 'Incinérateur',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Forage/incinerateur.jpg',
            'category' => 'eau',
            'position' => 27,
            'is_featured' => false,
        ],
        [
            'title' => 'Incinérateur — détail',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Forage/incinerateur1.jpg',
            'category' => 'eau',
            'position' => 28,
            'is_featured' => false,
        ],
        [
            'title' => 'Citerne ferro-ciment de 12 000 litres',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/Forage/citerne.jpg',
            'category' => 'eau',
            'position' => 29,
            'is_featured' => false,
        ],
        [
            'title' => 'Mobilier scolaire et de bureau',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/meubles/meuble.jpg',
            'category' => 'mobilier',
            'position' => 30,
            'is_featured' => false,
        ],
        [
            'title' => 'Équipements mobiliers',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/meubles/O.jpg',
            'category' => 'mobilier',
            'position' => 31,
            'is_featured' => false,
        ],
        [
            'title' => 'Équipements informatiques',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/meubles/ordi.jpg',
            'category' => 'mobilier',
            'position' => 32,
            'is_featured' => false,
        ],
        [
            'title' => 'Équipement lithographique',
            'description' => null,
            'image' => 'assetsgallery/images/gallerybcpad/meubles/lithp.png',
            'category' => 'mobilier',
            'position' => 33,
            'is_featured' => false,
        ],
    ];

    /**
     * Photos mises en avant sur l'accueil, utilisées tant que la table est vide.
     *
     * @var array<int, array<string, mixed>>
     */
    public const HIGHLIGHT_DEFAULTS = [
        [
            'title' => 'C.S. Monga',
            'description' => 'Le Centre de santé Monga se situe dans le Bas-Uélé ; le projet était financé par le Ministère du Plan, Japon 2019.',
            'image' => 'assetsgallery/images/galleryhome/gmonga.jpg',
            'category' => 'sante',
            'position' => 1,
        ],
        [
            'title' => 'Pont Luozi',
            'description' => 'Construit dans la cité de Luozi, financé par le Ministère du Plan.',
            'image' => 'assetsgallery/images/galleryhome/galpont.jpg',
            'category' => 'ponts',
            'position' => 2,
        ],
        [
            'title' => 'Forage Nsundi Kapita Longo',
            'description' => 'Forage Nsundi Kapita Longo, Luozi / Ministère du Plan.',
            'image' => 'assetsgallery/images/galleryhome/gforage.jpg',
            'category' => 'eau',
            'position' => 3,
        ],
        [
            'title' => 'ITP Lubau Mbanza-Ngoyo',
            'description' => 'École construite à Mbanza-Ngoyo, financée par World Vision / BCECO-PRISS.',
            'image' => 'assetsgallery/images/galleryhome/gecole.jpg',
            'category' => 'ecoles',
            'position' => 4,
        ],
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'position' => 'integer',
        ];
    }

    /**
     * Scope a query to only include active images, ordered.
     *
     * @param  Builder<GalleryImage>  $query
     * @return Builder<GalleryImage>
     */
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('position')->orderBy('id');
    }

    /**
     * Scope a query to only include featured images, ordered.
     *
     * @param  Builder<GalleryImage>  $query
     * @return Builder<GalleryImage>
     */
    #[Scope]
    protected function featured(Builder $query): Builder
    {
        return $query->where('is_featured', true)->orderBy('position')->orderBy('id');
    }

    /**
     * Toutes les photos à afficher sur la page Galerie (repli sur la liste historique si la table est vide).
     *
     * @return Collection<int, GalleryImage>
     */
    public static function visible(): Collection
    {
        try {
            if (static::query()->exists()) {
                return static::query()->active()->get();
            }
        } catch (Throwable) {
            // Base indisponible : on affiche la liste historique.
        }

        return collect(self::GALLERY_DEFAULTS)
            ->map(static fn (array $attributes): GalleryImage => new GalleryImage([...$attributes, 'is_active' => true]));
    }

    /**
     * Photos mises en avant sur la page d'accueil.
     *
     * @return Collection<int, GalleryImage>
     */
    public static function highlights(): Collection
    {
        try {
            if (static::query()->exists()) {
                return static::query()->active()->featured()->get();
            }
        } catch (Throwable) {
            // Base indisponible : on affiche la liste historique.
        }

        return collect(self::HIGHLIGHT_DEFAULTS)
            ->map(static fn (array $attributes): GalleryImage => new GalleryImage([...$attributes, 'is_active' => true, 'is_featured' => true]));
    }

    /**
     * Galerie groupée par catégorie, prête pour le composant partials.gallery.
     *
     * @return array<int, array{id: string, label: string, images: array<int, array{src: string, caption: string}>}>
     */
    public static function groupedForGallery(): array
    {
        $images = static::visible();

        $grouped = [];

        foreach (self::CATEGORIES as $key => $label) {
            $categoryImages = $images->where('category', $key)->values();

            if ($categoryImages->isEmpty()) {
                continue;
            }

            $grouped[] = [
                'id' => $key,
                'label' => $label,
                'images' => $categoryImages
                    ->map(static fn (GalleryImage $image): array => [
                        'src' => $image->imageUrl(),
                        'caption' => $image->title,
                    ])
                    ->all(),
            ];
        }

        return $grouped;
    }

    /**
     * Libellé de la catégorie de la photo.
     */
    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? (string) $this->category;
    }

    /**
     * URL publique de l'image (les espaces et accents des noms de fichiers sont encodés).
     */
    public function imageUrl(): string
    {
        $path = ltrim((string) $this->image, '/');
        $encoded = implode('/', array_map('rawurlencode', explode('/', $path)));

        return asset($encoded);
    }
}
