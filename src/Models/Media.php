<?php

declare(strict_types=1);

namespace App\Models;

abstract class Media
{
    private int $id;
    private string $title;
    protected string $synopsis;
    /** @var string[] */
    private array $genres;

    /** @param string[] $genres */
    public function __construct(int $id, string $title, string $synopsis, array $genres)
    {
        $this->id = $id;
        $this->title = $title;
        $this->synopsis = $synopsis;
        $this->genres = $genres;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getSynopsis(): string
    {
        return $this->synopsis;
    }

    /** @return string[] */
    public function getGenres(): array
    {
        return $this->genres;
    }

    abstract public function getType(): string;
}
