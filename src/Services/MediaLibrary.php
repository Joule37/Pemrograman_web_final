<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Media;

class MediaLibrary
{
    /** @var Media[] */
    private array $media = [];

    public function addMedia(Media $media): void
    {
        $this->media[] = $media;
    }

    /** @return Media[] */
    public function getAllMedia(): array
    {
        return $this->media;
    }

    public function findById(int $id): ?Media
    {
        foreach ($this->media as $item) {
            if ($item->getId() === $id) {
                return $item;
            }
        }
        return null;
    }

    /** @return Media[] */
    public function searchByTitle(string $keyword): array
    {
        $results = [];
        foreach ($this->media as $item) {
            if (stripos($item->getTitle(), $keyword) !== false) {
                $results[] = $item;
            }
        }
        return $results;
    }
}
