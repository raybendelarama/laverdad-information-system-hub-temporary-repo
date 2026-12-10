<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string $department
 * @property string|null $url
 * @property string|null $image
 * @property string $status
 * @property bool $show_on_hub
 * @property-read string|null $image_url
 */
class SystemPortal extends Model
{
    protected $fillable = [
        'title',
        'description',
        'department',
        'url',
        'image',
        'status',
        'show_on_hub',
    ];

    protected function casts(): array
    {
        return [
            'show_on_hub' => 'boolean',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        $image = $this->getAttribute('image');

        return $image === null ? null : asset('storage/'.(string) $image);
    }
}
