<?php
/**
 * Book cover helpers.
 *
 * To use a real cover, drop the image into assets/img/books/ named after the
 * book's slug: e.g. morning-mercies.jpg (jpg, jpeg, png or webp). It replaces
 * the generated SVG everywhere automatically. You can also set
 * 'image' => '/assets/img/books/any-name.jpg' on the book in data/books.php.
 *
 * Generated sample covers are built by `php tools/generate-covers.php`.
 */

function book_image(array $book): string
{
    if (!empty($book['image'])) {
        return implode('/', array_map('rawurlencode', explode('/', $book['image'])));
    }
    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        if (is_file(BASE_PATH . '/assets/img/books/' . $book['slug'] . '.' . $ext)) {
            return '/assets/img/books/' . $book['slug'] . '.' . $ext;
        }
    }
    return '/assets/img/books/' . $book['slug'] . '.svg';
}

/** Descriptive alternative text for informative cover images. */
function book_image_alt(array $book): string
{
    return $book['image_alt'] ?? $book['title'] . ' book cover';
}

/** Primary action for a catalog card. */
function book_buy_button(array $book, string $class = 'btn btn--outline-red btn--block'): string
{
    if (isset($book['edition'])) {
        $label = $book['edition'] === 'Catalog preview' ? 'View Book' : 'Buy Now';
        return '<a href="/bookstore/' . e($book['slug']) . '" class="' . e($class) . '">' . $label . '</a>';
    }
    if (!empty($book['buy_url'])) {
        return '<a href="' . e($book['buy_url']) . '" class="' . e($class) . '" target="_blank" rel="noopener">' . icon('book', 'icon icon--xs') . ' Buy Now</a>';
    }
    return '<button type="button" class="' . e($class) . '" data-open-modal>' . icon('book', 'icon icon--xs') . ' Request a Copy</button>';
}

/** True while a book still uses its generated sample cover. */
function book_has_sample_cover(array $book): bool
{
    return substr(book_image($book), -4) === '.svg';
}

function book_cover_svg(array $b): string
{
    [$bg, $accent, $text] = $b['palette'];
    $title = $b['title'];
    $author = strtoupper($b['author']);
    $w = 400; $h = 600;

    $motifs = [
        'road'     => "<path d='M200 600 L170 330 Q200 300 230 330 L200 600Z' fill='$text' opacity='.18'/><path d='M0 420 Q200 330 400 420 L400 600 0 600Z' fill='$accent' opacity='.25'/><path d='M200 210 v70 M182 232 h36' stroke='$text' stroke-width='6' stroke-linecap='round'/>",
        'sun'      => "<circle cx='200' cy='330' r='90' fill='$accent' opacity='.9'/><g stroke='$accent' stroke-width='4' opacity='.55'>" . implode('', array_map(fn($a) => "<line x1='200' y1='330' x2='" . (200 + 170 * cos(deg2rad($a))) . "' y2='" . (330 + 170 * sin(deg2rad($a))) . "'/>", range(180, 360, 20))) . "</g><rect y='330' width='400' height='270' fill='$bg'/><path d='M0 380 Q100 360 200 380 T400 380' stroke='$text' stroke-width='3' fill='none' opacity='.5'/>",
        'waves'    => implode('', array_map(fn($i) => "<path d='M0 " . (300 + $i * 38) . " Q50 " . (280 + $i * 38) . " 100 " . (300 + $i * 38) . " T200 " . (300 + $i * 38) . " T300 " . (300 + $i * 38) . " T400 " . (300 + $i * 38) . "' stroke='$accent' stroke-width='3' fill='none' opacity='" . (1 - $i * 0.14) . "'/>", range(0, 6))),
        'stars'    => implode('', array_map(fn($i) => "<circle cx='" . (37 * $i % 400) . "' cy='" . (60 + (71 * $i % 300)) . "' r='" . (1 + $i % 3) . "' fill='$text' opacity='.8'/>", range(1, 40))) . "<path d='M200 300 l14 30 h-28Z M186 330 h28 v60 h-28Z' fill='$accent'/><circle cx='200' cy='355' r='40' fill='$accent' opacity='.25'/>",
        'tree'     => "<rect x='192' y='330' width='16' height='110' fill='$text' opacity='.85'/><circle cx='200' cy='300' r='80' fill='$accent' opacity='.85'/><circle cx='150' cy='330' r='50' fill='$accent' opacity='.65'/><circle cx='250' cy='330' r='50' fill='$accent' opacity='.65'/><rect y='440' width='400' height='4' fill='$text' opacity='.4'/>",
        'flame'    => "<path d='M200 220 C260 300 270 340 240 400 C230 360 215 350 200 340 C200 380 180 400 160 410 C130 350 150 290 200 220Z' fill='$accent'/><path d='M120 450 h160' stroke='$text' stroke-width='2' opacity='.4'/>",
        'circle'   => "<circle cx='200' cy='320' r='110' fill='none' stroke='$accent' stroke-width='10'/><circle cx='200' cy='320' r='70' fill='$accent' opacity='.25'/>",
        'hills'    => "<path d='M0 420 Q100 330 200 400 T400 380 V600 H0Z' fill='$accent' opacity='.85'/><path d='M0 470 Q120 410 240 460 T400 450 V600 H0Z' fill='$text' opacity='.35'/><circle cx='300' cy='250' r='34' fill='$text' opacity='.9'/>",
        'moon'     => "<circle cx='270' cy='240' r='60' fill='$accent'/><circle cx='295' cy='225' r='55' fill='$bg'/>" . implode('', array_map(fn($i) => "<circle cx='" . (53 * $i % 400) . "' cy='" . (40 + (67 * $i % 420)) . "' r='2' fill='$text'/>", range(1, 30))) . "<path d='M0 480 Q200 420 400 480 V600 H0Z' fill='$accent' opacity='.3'/>",
        'grid'     => implode('', array_map(fn($i) => "<rect x='" . (60 + ($i % 4) * 75) . "' y='" . (230 + intdiv($i, 4) * 75) . "' width='55' height='55' fill='" . ($i % 5 === 0 ? $accent : $text) . "' opacity='" . ($i % 5 === 0 ? 1 : .12) . "'/>", range(0, 11))),
        'wheat'    => implode('', array_map(fn($i) => "<path d='M" . (110 + $i * 45) . " 470 Q" . (115 + $i * 45) . " 380 " . (125 + $i * 45) . " 300' stroke='$accent' stroke-width='3' fill='none'/><ellipse cx='" . (125 + $i * 45) . "' cy='300' rx='7' ry='18' fill='$accent'/>", range(0, 4))),
        'mountain' => "<path d='M0 470 L130 300 L200 380 L280 250 L400 470Z' fill='$accent' opacity='.85'/><path d='M280 250 L310 300 L290 295 L280 310 L265 290 Z' fill='$text'/><rect y='470' width='400' height='130' fill='$accent' opacity='.25'/>",
        'dove'     => "<path d='M120 360 C170 360 200 330 220 280 C230 320 260 350 320 350 L340 380 C280 395 230 385 200 360 L150 420 V380 C130 375 120 370 120 360Z' fill='$text'/><path d='M0 460 Q100 430 200 460 T400 460' stroke='$accent' stroke-width='5' fill='none'/>",
    ];
    $motif = $motifs[$b['motif']] ?? $motifs['circle'];

    // Title wrapping (max ~14 chars per line)
    $words = explode(' ', $title);
    $lines = []; $line = '';
    foreach ($words as $word) {
        if (strlen($line . ' ' . $word) > 14 && $line !== '') { $lines[] = $line; $line = $word; }
        else { $line = trim($line . ' ' . $word); }
    }
    $lines[] = $line;
    $titleSvg = '';
    $size = count($lines) > 2 ? 40 : 46;
    foreach ($lines as $i => $l) {
        $y = 92 + $i * ($size + 6);
        $titleSvg .= "<text x='200' y='$y' text-anchor='middle' font-family='Georgia, \"Times New Roman\", serif' font-size='$size' font-weight='700' fill='$text'>" . htmlspecialchars($l, ENT_QUOTES) . "</text>";
    }

    return "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 $w $h' width='$w' height='$h' role='img' aria-label='" . htmlspecialchars($title, ENT_QUOTES) . " book cover'>"
        . "<defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'><stop offset='0' stop-color='$bg'/><stop offset='1' stop-color='$bg' stop-opacity='.86'/></linearGradient>"
        . "<linearGradient id='spine' x1='0' x2='1'><stop offset='0' stop-color='#000' stop-opacity='.35'/><stop offset='.06' stop-color='#fff' stop-opacity='.18'/><stop offset='.1' stop-color='#000' stop-opacity='0'/></linearGradient></defs>"
        . "<rect width='$w' height='$h' fill='$bg'/><rect width='$w' height='$h' fill='url(#g)'/>"
        . $motif . $titleSvg
        . "<rect x='160' y='" . (100 + count($lines) * ($size + 6)) . "' width='80' height='3' fill='$accent'/>"
        . "<text x='200' y='560' text-anchor='middle' font-family='Helvetica, Arial, sans-serif' font-size='17' letter-spacing='4' fill='$text' opacity='.9'>" . htmlspecialchars($author, ENT_QUOTES) . "</text>"
        . "<rect width='$w' height='$h' fill='url(#spine)'/></svg>";
}
