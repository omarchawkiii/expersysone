<?php

namespace App\Models;

use App\Support\Media;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['slug', 'title', 'icon', 'summary', 'body', 'sort', 'is_published'])]
class HelpArticle extends Model
{
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort')->orderBy('title');
    }

    /**
     * Body with anchors on every h2/h3, plus the table of contents built from them.
     *
     * @return array{html: string, toc: array<int, array{id: string, label: string, level: int}>}
     */
    public function rendered(): array
    {
        $toc = [];

        $html = preg_replace_callback('/<h([23])[^>]*>(.*?)<\/h\1>/su', function (array $match) use (&$toc): string {
            $label = trim(html_entity_decode(strip_tags($match[2]), ENT_QUOTES | ENT_HTML5));
            $id = Str::slug($label).'-'.count($toc);
            $toc[] = ['id' => $id, 'label' => $label, 'level' => (int) $match[1]];

            return "<h{$match[1]} id=\"{$id}\">{$match[2]}</h{$match[1]}>";
        }, (string) $this->body);

        return ['html' => $this->describeImages((string) $html), 'toc' => $toc];
    }

    private function describeImages(string $html): string
    {
        $number = 0;

        return preg_replace_callback('/<img\b([^>]*?)\/?>/su', function (array $match) use (&$number): string {
            $number++;
            $attributes = $match[1];

            if (! preg_match('/\balt="[^"]+"/', $attributes)) {
                $attributes = preg_replace('/\s*\balt=""/', '', $attributes);
                $attributes .= ' alt="'.e("SpotLight TMS {$this->title}, screenshot {$number}").'"';
            }

            if (! str_contains($attributes, 'loading=')) {
                $attributes .= ' loading="lazy" decoding="async"';
            }

            if (! str_contains($attributes, 'width=') && preg_match('/\bsrc="([^"]+)"/', $attributes, $source)
                && $size = Media::dimensions($source[1])) {
                $attributes .= " width=\"{$size[0]}\" height=\"{$size[1]}\"";
            }

            return "<img{$attributes}>";
        }, $html);
    }

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }
}
