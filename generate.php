<?php


error_reporting(0);

if (empty($_POST['text'])) {
    echo json_encode(['success' => false, 'message' => 'Teks tidak boleh kosong']);
    exit;
}

$text = $_POST['text'];
$name = $_POST['name'] ?? '';
$bgColorHex = $_POST['bgColor'] ?? '#fff1f8';
$bubbleColorHex = $_POST['bubbleColor'] ?? '#ffd1dc';
$nameColorHex = $_POST['nameColor'] ?? '#ff69b4';
$profileChoice = $_POST['profileChoice'] ?? 'light';

$uploadDir = 'generated/';
$fontPath = __DIR__ . '/fonts/arial.ttf';

$defaultProfiles = [
    'light' => __DIR__ . '/assets/profile_light.png',
    'dark' => __DIR__ . '/assets/profile_dark.png',
];

if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

// Faktor skala HD
$scale = 1.5;

// Hasil Gambar dasar
$width = 450 * $scale;
$height = 250 * $scale;
$image = imagecreatetruecolor($width, $height);
imagesavealpha($image, true);
$transColor = imagecolorallocatealpha($image, 0, 0, 0, 127);
imagefill($image, 0, 0, $transColor);

// Fungsi HEX ke RGB
function hexToRGB($hex) {
    return sscanf($hex, "#%02x%02x%02x");
}

// Background Hasil
list($r, $g, $b) = hexToRGB($bgColorHex);
$r = max(0, $r - 5);
$g = max(0, $g - 5);
$b = max(0, $b - 5);
$bgColor = imagecolorallocate($image, $r, $g, $b);
imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

// Upload background jika ada
if (isset($_FILES['background']) && $_FILES['background']['tmp_name']) {
    $bgPath = $_FILES['background']['tmp_name'];
    $bgImage = imagecreatefromstring(file_get_contents($bgPath));
    imagecopyresampled($image, $bgImage, 0, 0, 0, 0, $width, $height, imagesx($bgImage), imagesy($bgImage));
}

// Parameter teks dan layout
$fontSize = (int)(12 * $scale);
$nameFontSize = (int)(16 * $scale);

$profileSize = (int)(45 * $scale);
$gapBetween = (int)(8 * $scale);

$paddingX = (int)(16 * $scale);
$paddingY = (int)(12 * $scale);

$maxBubbleWidth = (int)(380 * $scale);
$radius = (int)(20 * $scale);

// Pisah teks jadi beberapa baris
function wrapText($text, $font, $size, $maxWidth) {
    $words = explode(' ', $text);
    $lines = [];
    $line = '';

    foreach ($words as $word) {
        $testLine = $line ? "$line $word" : $word;
        $box = imagettfbbox($size, 0, $font, $testLine);
        $lineWidth = $box[2] - $box[0];
        if ($lineWidth > $maxWidth && $line) {
            $lines[] = $line;
            $line = $word;
        } else {
            $line = $testLine;
        }
    }

    if ($line) $lines[] = $line;
    return $lines;
}

$textLines = wrapText($text, $fontPath, $fontSize, $maxBubbleWidth - 2 * $paddingX);
$textHeight = count($textLines) * ($fontSize + (6 * $scale));

// Ukuran nama jika ada
$nameHeight = 0;
if (!empty($name)) {
    $nameBox = imagettfbbox($nameFontSize, 0, $fontPath, $name);
    $nameHeight = $nameBox[1] - $nameBox[7] + (10 * $scale);
}

$bubbleHeight = $nameHeight + $textHeight + 2 * $paddingY;

// Hitung lebar maksimum dari baris teks
$maxLineWidth = 0;
foreach ($textLines as $line) {
    $box = imagettfbbox($fontSize, 0, $fontPath, $line);
    $lineWidth = $box[2] - $box[0];
    if ($lineWidth > $maxLineWidth) {
        $maxLineWidth = $lineWidth;
    }
}

$bubbleWidth = $maxLineWidth + 2 * $paddingX;
$totalWidth = $profileSize + $gapBetween + $bubbleWidth;
$totalHeight = max($bubbleHeight, $profileSize);

// Ukuran canvas otomatis
$width = ($totalWidth + 80 * $scale);
$height = ($totalHeight + 80 * $scale);

$image = imagecreatetruecolor($width, $height);
imagesavealpha($image, true);

$transColor = imagecolorallocatealpha($image, 0, 0, 0, 127);
imagefill($image, 0, 0, $transColor);

$centerY = ($height - $totalHeight) / 2;
$centerX = ($width - $totalWidth) / 2;

$profileX = $centerX;
$profileY = $centerY;

$bubbleX = $profileX + $profileSize + $gapBetween;
$bubbleY = ($height - $bubbleHeight) / 2;

// ========== BAGIAN SHADOW BARU ========== //

// Buat layer shadow
$shadow = imagecreatetruecolor($width, $height);
imagesavealpha($shadow, true);
$transShadow = imagecolorallocatealpha($shadow, 0, 0, 0, 127);
imagefill($shadow, 0, 0, $transShadow);

// Warna shadow — dibuat lebih transparan
$shadowColor = imagecolorallocatealpha($image, 0, 0, 0, 125);

// Gambar bentuk bubble di layer shadow
$offsetX = 2 * $scale; // Sedikit lebih kecil offset X
$offsetY = 2 * $scale; // Naikin shadow ke atas

imagefilledrectangle($shadow, $bubbleX + $offsetX + $radius, $bubbleY + $offsetY, $bubbleX + $bubbleWidth - $radius + $offsetX, $bubbleY + $bubbleHeight + $offsetY, $shadowColor);
imagefilledrectangle($shadow, $bubbleX + $offsetX, $bubbleY + $offsetY + $radius, $bubbleX + $offsetX + $bubbleWidth, $bubbleY + $offsetY + $bubbleHeight - $radius, $shadowColor);
imagefilledellipse($shadow, $bubbleX + $offsetX + $radius, $bubbleY + $offsetY + $radius, $radius * 2, $radius * 2, $shadowColor);
imagefilledellipse($shadow, $bubbleX + $offsetX + $bubbleWidth - $radius, $bubbleY + $offsetY + $radius, $radius * 2, $radius * 2, $shadowColor);
imagefilledellipse($shadow, $bubbleX + $offsetX + $radius, $bubbleY + $offsetY + $bubbleHeight - $radius, $radius * 2, $radius * 2, $shadowColor);
imagefilledellipse($shadow, $bubbleX + $offsetX + $bubbleWidth - $radius, $bubbleY + $offsetY + $bubbleHeight - $radius, $radius * 2, $radius * 2, $shadowColor);

// Blur supaya halus
for ($i = 0; $i < 7; $i++) { // Lebih banyak blur supaya lebih smooth
    imagefilter($shadow, IMG_FILTER_GAUSSIAN_BLUR);
}

// Gabungkan shadow ke gambar utama
imagecopymerge_alpha($image, $shadow, 0, 0, 0, 0, $width, $height, 10);
imagedestroy($shadow);

function imagecopymerge_alpha($dst_im, $src_im, $dst_x, $dst_y, $src_x, $src_y, $src_w, $src_h, $pct) {
    $cut = imagecreatetruecolor($src_w, $src_h);
    imagecopy($cut, $dst_im, 0, 0, $dst_x, $dst_y, $src_w, $src_h);
    imagecopy($cut, $src_im, 0, 0, $src_x, $src_y, $src_w, $src_h);
    imagecopymerge($dst_im, $cut, $dst_x, $dst_y, 0, 0, $src_w, $src_h, $pct);
}

// ========== AKHIR BAGIAN SHADOW BARU ========== //

// Gambar bubble utama
list($br, $bg, $bb) = hexToRGB($bubbleColorHex);
$bubbleColor = imagecolorallocate($image, $br, $bg, $bb);

imagefilledrectangle($image, $bubbleX + $radius, $bubbleY, $bubbleX + $bubbleWidth - $radius, $bubbleY + $bubbleHeight, $bubbleColor);
imagefilledrectangle($image, $bubbleX, $bubbleY + $radius, $bubbleX + $bubbleWidth, $bubbleY + $bubbleHeight - $radius, $bubbleColor);
imagefilledellipse($image, $bubbleX + $radius, $bubbleY + $radius, $radius * 2, $radius * 2, $bubbleColor);
imagefilledellipse($image, $bubbleX + $bubbleWidth - $radius, $bubbleY + $radius, $radius * 2, $radius * 2, $bubbleColor);
imagefilledellipse($image, $bubbleX + $radius, $bubbleY + $bubbleHeight - $radius, $radius * 2, $radius * 2, $bubbleColor);
imagefilledellipse($image, $bubbleX + $bubbleWidth - $radius, $bubbleY + $bubbleHeight - $radius, $radius * 2, $radius * 2, $bubbleColor);

// ========== BAGIAN SHADOW FOTO PROFIL ========== //

// Buat layer shadow untuk profile
$profileShadow = imagecreatetruecolor($width, $height);
imagesavealpha($profileShadow, true);
$transShadowProfile = imagecolorallocatealpha($profileShadow, 0, 0, 0, 127);
imagefill($profileShadow, 0, 0, $transShadowProfile);

// Warna shadow profile
$shadowProfileColor = imagecolorallocatealpha($image, 0, 0, 0, 125);

// Posisi offset shadow
$profileOffsetX = 1 * $scale;
$profileOffsetY = 1 * $scale;

// Gambar lingkaran shadow
imagefilledellipse(
    $profileShadow,
    $profileX + ($profileSize / 2) + $profileOffsetX,
    $profileY + ($profileSize / 2) + $profileOffsetY,
    $profileSize,
    $profileSize,
    $shadowProfileColor
);

// Blur supaya halus
for ($i = 0; $i < 7; $i++) {
    imagefilter($profileShadow, IMG_FILTER_GAUSSIAN_BLUR);
}

// Gabungkan shadow profile ke gambar utama
imagecopymerge_alpha($image, $profileShadow, 0, 0, 0, 0, $width, $height, 10);
imagedestroy($profileShadow);

// ========== AKHIR BAGIAN SHADOW FOTO PROFIL ========== //

// Tulis nama jika ada
$currentY = $bubbleY + $paddingY;
if (!empty($name)) {
    list($nr, $ng, $nb) = hexToRGB($nameColorHex);
    $nameColor = imagecolorallocate($image, $nr, $ng, $nb);
    imagettftext($image, $nameFontSize, 0, $bubbleX + $paddingX, $currentY + $nameFontSize, $nameColor, $fontPath, $name);
    $currentY += $nameHeight;
}

// Tulis teks
$textColor = imagecolorallocate($image, 0, 0, 0);
foreach ($textLines as $line) {
    imagettftext($image, $fontSize, 0, $bubbleX + $paddingX, $currentY + $fontSize, $textColor, $fontPath, $line);
    $currentY += $fontSize + (6 * $scale);
}

// Gambar profil bulat
$profileSrc = null;
if ($profileChoice === 'custom' && isset($_FILES['profile']) && $_FILES['profile']['tmp_name']) {
    $profileSrc = imagecreatefromstring(file_get_contents($_FILES['profile']['tmp_name']));
} elseif (isset($defaultProfiles[$profileChoice])) {
    $profileSrc = imagecreatefrompng($defaultProfiles[$profileChoice]);
}

if ($profileSrc) {
    $circle = imagecreatetruecolor($profileSize, $profileSize);
    imagesavealpha($circle, true);
    $trans = imagecolorallocatealpha($circle, 0, 0, 0, 127);
    imagefill($circle, 0, 0, $trans);

    $resized = imagecreatetruecolor($profileSize, $profileSize);
    imagesavealpha($resized, true);
    imagefill($resized, 0, 0, $trans);
    imagecopyresampled($resized, $profileSrc, 0, 0, 0, 0, $profileSize, $profileSize, imagesx($profileSrc), imagesy($profileSrc));

    for ($x = 0; $x < $profileSize; $x++) {
        for ($y = 0; $y < $profileSize; $y++) {
            $dx = $x - $profileSize / 2;
            $dy = $y - $profileSize / 2;
            if (sqrt($dx * $dx + $dy * $dy) <= $profileSize / 2) {
                $rgba = imagecolorsforindex($resized, imagecolorat($resized, $x, $y));
                $color = imagecolorallocatealpha($circle, $rgba['red'], $rgba['green'], $rgba['blue'], $rgba['alpha']);
            } else {
                $color = $trans;
            }
            imagesetpixel($circle, $x, $y, $color);
        }
    }

    imagecopy($image, $circle, $profileX, $profileY, 0, 0, $profileSize, $profileSize);
}

// Simpan gambar
$filename = 'chat_' . time() . '.png';
$filepath = $uploadDir . $filename;
imagesavealpha($image, true);
imagepng($image, $filepath);
imagedestroy($image);

echo json_encode([
    'success' => true,
    'image_url' => $filepath
]);
?>
