<?php

declare(strict_types=1);

use App\Models\Anime;
use App\Models\Media;
use App\Models\User;
use App\Services\MediaLibrary;

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

function readInput(string $prompt): string
{
    echo $prompt;
    $input = fgets(STDIN);
    return $input === false ? '' : trim($input);
}

function printMediaList(array $items): void
{
    if ($items === []) {
        echo "Belum ada media yang ditemukan.\n";
        return;
    }

    foreach ($items as $media) {
        if (!$media instanceof Media) {
            continue;
        }
        echo sprintf("[%d] %s (%s)\n", $media->getId(), $media->getTitle(), $media->getType());
    }
}

function printMediaDetail(Media $media): void
{
    echo "\n--- DETAIL MEDIA ---\n";
    echo "ID       : {$media->getId()}\n";
    echo "Judul    : {$media->getTitle()}\n";
    echo "Tipe     : {$media->getType()}\n";
    echo "Sinopsis : {$media->getSynopsis()}\n";
    echo "Genre    : " . implode(', ', $media->getGenres()) . "\n";

    if ($media instanceof Anime) {
        echo "Episode  : {$media->getEpisodes()}\n";
        echo "Skor     : " . number_format($media->getScore(), 1) . "\n";
        echo "Aura     : {$media->getAura()}\n";
    }
}

$library = new MediaLibrary();
$user = new User('VibeExplorer');

// Data awal simulasi FlipPlay (contoh data untuk pengujian backend).
$library->addMedia(new Anime(1, 'Frieren: Beyond Journey’s End', 'Perjalanan Frieren memahami arti waktu, kenangan, dan hubungan manusia.', ['Adventure', 'Drama', 'Fantasy'], 28, 9.3, 'melancholy'));
$library->addMedia(new Anime(2, 'Jujutsu Kaisen', 'Para penyihir bertarung melawan kutukan yang mengancam manusia.', ['Action', 'Fantasy'], 24, 8.6, 'energy'));
$library->addMedia(new Anime(3, 'Haikyuu!!', 'Tim voli Karasuno berjuang untuk mencapai panggung nasional.', ['Sports', 'Comedy'], 25, 8.7, 'energy'));
$library->addMedia(new Anime(4, 'Violet Evergarden', 'Seorang mantan tentara mencari makna emosi melalui surat-surat.', ['Drama', 'Slice of Life'], 13, 8.7, 'melancholy'));

$running = true;
while ($running) {
    echo "\n====================================\n";
    echo "       FLIPPLAY - THE VIBE GRID     \n";
    echo "====================================\n";
    echo "1. Tambahkan media ke library\n";
    echo "2. Tampilkan daftar media\n";
    echo "3. Cari media berdasarkan judul\n";
    echo "4. Tampilkan detail media\n";
    echo "5. Tambahkan media ke koleksi pengguna\n";
    echo "6. Tampilkan koleksi pengguna\n";
    echo "0. Keluar\n";

    $choice = readInput('Pilih menu: ');

    switch ($choice) {
        case '1':
            $id = count($library->getAllMedia()) + 1;
            $title = readInput('Judul anime: ');
            $synopsis = readInput('Sinopsis singkat: ');
            $genreInput = readInput('Genre (pisahkan dengan koma): ');
            $genres = array_values(array_filter(array_map('trim', explode(',', $genreInput))));
            $episodesInput = readInput('Jumlah episode: ');
            $scoreInput = readInput('Skor (0-10): ');
            $episodes = filter_var($episodesInput, FILTER_VALIDATE_INT);
            $score = filter_var($scoreInput, FILTER_VALIDATE_FLOAT);

            if ($title === '' || $synopsis === '' || $episodes === false || $episodes < 0 || $score === false || $score < 0 || $score > 10) {
                echo "Input tidak valid. Media tidak ditambahkan.\n";
                break;
            }

            $library->addMedia(new Anime($id, $title, $synopsis, $genres, $episodes, (float) $score));
            echo "Media berhasil ditambahkan ke FlipPlay!\n";
            break;

        case '2':
            echo "\n--- DAFTAR MEDIA FLIPPLAY ---\n";
            printMediaList($library->getAllMedia());
            break;

        case '3':
            $keyword = readInput('Masukkan judul yang dicari: ');
            echo "\n--- HASIL PENCARIAN ---\n";
            printMediaList($library->searchByTitle($keyword));
            break;

        case '4':
            $id = filter_var(readInput('Masukkan ID media: '), FILTER_VALIDATE_INT);
            $media = $id === false ? null : $library->findById($id);
            if ($media === null) {
                echo "Media dengan ID tersebut tidak ditemukan.\n";
            } else {
                printMediaDetail($media);
            }
            break;

        case '5':
            echo "\nPilih media yang ingin disimpan:\n";
            printMediaList($library->getAllMedia());
            $id = filter_var(readInput('Masukkan ID media: '), FILTER_VALIDATE_INT);
            $media = $id === false ? null : $library->findById($id);
            if ($media === null) {
                echo "Media tidak ditemukan.\n";
            } elseif ($user->addToCollection($media)) {
                echo "{$media->getTitle()} berhasil ditambahkan ke koleksi {$user->getUsername()}.\n";
            } else {
                echo "Media tersebut sudah ada di koleksi.\n";
            }
            break;

        case '6':
            echo "\n--- KOLEKSI {$user->getUsername()} ---\n";
            printMediaList($user->getCollection());
            break;

        case '0':
            $running = false;
            echo "Terima kasih sudah menjelajahi FlipPlay. See you in another vibe!\n";
            break;

        default:
            echo "Pilihan tidak tersedia. Silakan pilih menu 0-6.\n";
    }
}
