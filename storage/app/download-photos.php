<?php
// Downloads the real photos/video listed in photos.php into public/, so the site doesn't depend on Wikimedia.
$file = __DIR__.'/../../database/seeders/data/photos.php';
$photos = require $file;
$ctx = stream_context_create(['http' => ['header' => "User-Agent: GoHikingSiteBuilder/1.0 (local site build)\r\n", 'timeout' => 120]]);
$ok = 0; $bytes = 0;
foreach ($photos as $key => &$p) {
    $big = in_array($key, ['hero']) || str_starts_with($key, 'page_') || str_starts_with($key, 'dest_') || str_starts_with($key, 'trip_');
    $url = $big ? str_replace('/1280px-', '/1920px-', $p['url']) : $p['url'];
    $ext = strtolower(pathinfo(parse_url($p['url'], PHP_URL_PATH), PATHINFO_EXTENSION)) ?: 'jpg';
    $ext = in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) ? $ext : 'jpg';
    $rel = '/images/photos/'.$key.'.'.$ext;
    $dest = __DIR__.'/../../public'.$rel;
    if (! file_exists($dest) || filesize($dest) < 1000) {
        $data = @file_get_contents($url, false, $ctx);
        if ($data === false && $big) { $data = @file_get_contents($p['url'], false, $ctx); }
        if ($data === false || strlen($data) < 1000) { fwrite(STDERR, "FAIL $key\n"); sleep(2); continue; }
        file_put_contents($dest, $data);
        sleep(3);
    }
    $p['local'] = $rel; $ok++; $bytes += filesize($dest);
}
unset($p);
// real video for the hero (CC0, Murchison Falls on the Nile)
$video = [
    'url' => 'https://upload.wikimedia.org/wikipedia/commons/transcoded/f/fc/Top_of_Murchison_Falls.webm/Top_of_Murchison_Falls.webm.1080p.vp9.webm',
    'title' => 'Top of Murchison Falls.webm', 'page' => 'https://commons.wikimedia.org/wiki/File:Top_of_Murchison_Falls.webm',
    'author' => 'BMKME', 'license' => 'CC0', 'license_url' => 'https://creativecommons.org/publicdomain/zero/1.0/', 'local' => '/videos/murchison-falls.webm',
];
$vdest = __DIR__.'/../../public/videos/murchison-falls.webm';
if (! file_exists($vdest)) {
    $v = @file_get_contents($video['url'], false, $ctx);
    if ($v) { file_put_contents($vdest, $v); } else { fwrite(STDERR, "FAIL video\n"); }
}
if (file_exists($vdest)) { $photos['video_hero'] = $video; $bytes += filesize($vdest); }
file_put_contents($file, "<?php\n\n// Real photographs/video from Wikimedia Commons (free licences, credited on /p/photo-credits). Local copies live in public/images/photos and public/videos.\nreturn ".var_export($photos, true).";\n");
echo "$ok photos downloaded, total ".round($bytes / 1048576, 1)." MB\n";
