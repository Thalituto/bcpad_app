<?php

namespace App\Models;

use App\Observers\VideoObserver;
use Database\Factories\VideoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Throwable;

#[Fillable(['title', 'url'])]
#[ObservedBy([VideoObserver::class])]
class Video extends Model
{
    /** @use HasFactory<VideoFactory> */
    use HasFactory;

    /**
     * Vidéos historiques, utilisées tant que la table est vide.
     *
     * @var array<int, array{title: string, url: string}>
     */
    public const DEFAULTS = [
        ['title' => 'Résumé des activités 2023-2025 – BCPAD / 23e CEC', 'url' => 'https://youtu.be/Taj-HoffZv8?si=nzcB8n9dz09MQz1u'],
        ['title' => 'Activités du BCPAD 2021-2023', 'url' => 'https://www.youtube.com/watch?v=lNCCLmx9mkA'],
        ['title' => 'BCPAD, travaux territoire de Luozi 2017 2018', 'url' => 'https://youtu.be/Q1Zf7LBvKe8'],
        ['title' => 'BCPAD, activités_2017-2019', 'url' => 'https://youtu.be/8Rv1LGidzak'],
    ];

    /**
     * Vidéos à afficher sur le site (les plus récentes d'abord ; repli sur la liste historique
     * si la table est vide ou inaccessible).
     *
     * @return Collection<int, Video>
     */
    public static function visible(): Collection
    {
        try {
            $videos = static::query()->orderByDesc('id')->get();

            if ($videos->isNotEmpty()) {
                return $videos;
            }
        } catch (Throwable) {
            // Base indisponible : on affiche la liste historique.
        }

        return collect(self::DEFAULTS)
            ->map(static fn (array $attributes): Video => new Video($attributes));
    }

    /**
     * Identifiant YouTube extrait du lien (watch, youtu.be, shorts, embed).
     */
    public function youtubeId(): ?string
    {
        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', (string) $this->url, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    /**
     * URL d'intégration YouTube (sans lecture automatique).
     */
    public function embedUrl(): ?string
    {
        $id = $this->youtubeId();

        return $id ? 'https://www.youtube.com/embed/'.$id : null;
    }

    /**
     * Vignette YouTube de la vidéo.
     */
    public function thumbnailUrl(): ?string
    {
        $id = $this->youtubeId();

        return $id ? 'https://i.ytimg.com/vi/'.$id.'/hqdefault.jpg' : null;
    }
}
