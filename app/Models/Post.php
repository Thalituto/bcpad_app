<?php

namespace App\Models;

use App\Observers\PostObserver;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['title', 'slug', 'content', 'image', 'user_id', 'writer_email', 'published', 'published_at'])]
#[ObservedBy([PostObserver::class])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    /**
     * Balises HTML autorisées dans le contenu des articles.
     */
    private const ALLOWED_HTML_TAGS = '<p><br><strong><b><em><i><u><s><a><ul><ol><li><h2><h3><h4><blockquote><code><pre><hr><table><thead><tbody><tr><th><td><img><span><figure><figcaption>';

    /**
     * Génère un slug unique (jamais uniquement numérique) à partir du titre.
     */
    protected static function booted(): void
    {
        static::saving(function (Post $post): void {
            if (blank($post->slug)) {
                $post->slug = $post->generateUniqueSlug();
            }
        });
    }

    /**
     * Clé de route publique : le slug plutôt que l'identifiant technique.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Génère un slug unique à partir du titre de l'article.
     */
    private function generateUniqueSlug(): string
    {
        $base = Str::slug((string) $this->title) ?: 'article';

        if (is_numeric($base)) {
            $base = 'article-'.$base;
        }

        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($this->exists, static fn ($query) => $query->whereKeyNot($this->getKey()))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Get the user who wrote the post.
     *
     * @return BelongsTo<User, $this>
     */
    public function writer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope a query to only include published posts whose publication date has passed.
     *
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('published', true)
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Get the display name of the post author.
     */
    public function authorName(): string
    {
        return $this->writer?->name ?: 'BCPAD';
    }

    /**
     * Contenu de l'article prêt à être affiché (HTML échappé ou HTML de l'éditeur).
     */
    public function contentHtml(): string
    {
        if (preg_match('/<(?:p|br|h[1-6]|ul|ol|li|strong|em|div|blockquote|a|table|figure|img)\b/i', $this->content) === 1) {
            return strip_tags($this->content, self::ALLOWED_HTML_TAGS);
        }

        return nl2br(e($this->content));
    }

    /**
     * Temps de lecture estimé (en minutes, base 200 mots/minute).
     */
    public function readingTime(): int
    {
        $text = trim(strip_tags($this->contentHtml()));
        $words = preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return max(1, (int) ceil(count($words) / 200));
    }

    /**
     * Initiales de l'auteur (pour l'avatar).
     */
    public function authorInitials(): string
    {
        $parts = preg_split('/\s+/u', trim($this->authorName()), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : 'B';
    }

    /**
     * Extrait texte brut du contenu, tronqué à la longueur demandée.
     */
    public function excerpt(int $length = 100): string
    {
        $text = (string) preg_replace('/<br\s*\/?>/i', ' ', $this->contentHtml());
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));

        return Str::limit($text, $length);
    }
}
