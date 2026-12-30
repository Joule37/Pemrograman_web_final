<?php

declare(strict_types=1);

namespace App\Models;

class User
{
    private string $username;
    /** @var Media[] */
    private array $collection = [];

    public function __construct(string $username)
    {
        $this->username = $username;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function addToCollection(Media $media): bool
    {
        foreach ($this->collection as $item) {
            if ($item->getId() === $media->getId()) {
                return false;
            }
        }

        $this->collection[] = $media;
        return true;
    }

    /** @return Media[] */
    public function getCollection(): array
    {
        return $this->collection;
    }
}
