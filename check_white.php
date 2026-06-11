<?php
$files = ['public/images/1 (1).png', 'public/images/1 (2).png', 'public/images/1 (3).png'];
foreach ($files as $file) {
    if (!file_exists($file)) continue;
    $im = imagecreatefrompng($file);
    $w = imagesx($im);
    $h = imagesy($im);
    
    // Check how many rows at the top and bottom are pure white (RGB 255,255,255 or transparent)
    $top_white_rows = 0;
    for ($y = 0; $y < $h; $y++) {
        $is_row_white = true;
        for ($x = 0; $x < $w; $x++) {
            $color = imagecolorat($im, $x, $y);
            $rgba = imagecolorsforindex($im, $color);
            // transparent (alpha = 127) or close to white (R,G,B > 250)
            if ($rgba['alpha'] < 120 && ($rgba['red'] < 250 || $rgba['green'] < 250 || $rgba['blue'] < 250)) {
                $is_row_white = false;
                break;
            }
        }
        if ($is_row_white) {
            $top_white_rows++;
        } else {
            break;
        }
    }
    
    $bottom_white_rows = 0;
    for ($y = $h - 1; $y >= 0; $y--) {
        $is_row_white = true;
        for ($x = 0; $x < $w; $x++) {
            $color = imagecolorat($im, $x, $y);
            $rgba = imagecolorsforindex($im, $color);
            if ($rgba['alpha'] < 120 && ($rgba['red'] < 250 || $rgba['green'] < 250 || $rgba['blue'] < 250)) {
                $is_row_white = false;
                break;
            }
        }
        if ($is_row_white) {
            $bottom_white_rows++;
        } else {
            break;
        }
    }
    
    echo "$file ($w x $h):\n";
    echo "  Top white/transparent rows: $top_white_rows\n";
    echo "  Bottom white/transparent rows: $bottom_white_rows\n";
}
