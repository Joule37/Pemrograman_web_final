<?php

declare(strict_types=1);

namespace App\Models;

class Anime extends Media
{
    private int $episodes;
    private float $score;
    private string $aura;

    /** @param string[] $genres */
    public function __construct(
        int $id,
        string $title,
        string $synopsis,
        array $genres,
        int $episodes,
        float $score,
        string $aura = 'all'
    ) {
        parent::__construct($id, $title, $synopsis, $genres);
        $this->episodes = $episodes;
        $this->score = $score;
        $this->aura = $aura;
    }

    public function getEpisodes(): int
    {
        return $this->episodes;
    }

    public function getScore(): float
    {
        return $this->score;
    }

    public function getAura(): string
    {
        return $this->aura;
    }

    public function getType(): string
    {
        return 'Anime';
    }
}
