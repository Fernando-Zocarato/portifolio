<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title', 'summary', 'technologies', 'demo_url', 'code_url',
        'image_url', 'is_demo', 'sort_order', 'color', 'gallery', 'note',
    ];

    protected $casts = [
        'technologies' => 'array',
        'is_demo' => 'boolean',
        'gallery' => 'array',
    ];

    /** Telas do projeto; sem galeria, usa a imagem principal. */
    public function screens(): array
    {
        if ($this->gallery) {
            return $this->gallery;
        }

        return $this->image_url
            ? [['label' => $this->title, 'image' => $this->image_url, 'mobile' => null]]
            : [];
    }

    /** Tamanhos disponíveis da tela, para não baixar a imagem grande sem precisar. */
    public function sizesFor(string $image): ?string
    {
        $medium = preg_replace('/\.webp$/', '-w1200.webp', $image);

        return $medium !== $image && str_starts_with($image, '/') && is_file(public_path($medium))
            ? "$medium 1200w, $image 2880w"
            : null;
    }

    /** Entre texto claro e escuro, usa o de maior contraste com a cor do projeto. */
    public function textColor(): string
    {
        $background = $this->luminance($this->color ?? '#2c3135');
        $light = 1.05 / ($background + 0.05);
        $dark = ($background + 0.05) / ($this->luminance('#14171a') + 0.05);

        return $light >= $dark ? '#ffffff' : '#14171a';
    }

    private function luminance(string $color): float
    {
        [$red, $green, $blue] = array_map(function (string $pair): float {
            $value = hexdec($pair) / 255;

            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, str_split(ltrim($color, '#'), 2));

        return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
    }
}
