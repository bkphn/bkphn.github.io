<?php
require __DIR__ . '/src/lang/bootstrap.php';
$routes = ['/', '/publikacje/', '/dzialalnosc/', '/lab/', '/lab/atlas/', '/lab/conway/', '/lab/decipher/', '/lab/grafy/', '/lab/shuffle/', '/lab/turing/'];
$domain = 'https://adamdrazyk.pl';
$xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
foreach (['pl', 'en', 'szl'] as $lang) {
    foreach ($routes as $route) {
        $url = $domain . site_url($route, $lang);
        $xml .= "  <url>\n    <loc>$url</loc>\n";
        foreach (['pl', 'en', 'szl'] as $alternate) {
            $xml .= '    <xhtml:link rel="alternate" hreflang="' . $alternate . '" href="' . $domain . site_url($route, $alternate) . '"/>' . "\n";
        }
        $xml .= '    <xhtml:link rel="alternate" hreflang="x-default" href="' . $domain . site_url($route, 'pl') . '"/>' . "\n  </url>\n";
        if (!str_starts_with($route, '/lab/')) continue;
        $old = site_url(str_replace('/lab/', '/dodatki/', $route), $lang);
        $new = site_url($route, $lang);
        $directory = __DIR__ . '/dist' . $old;
        if (!is_dir($directory)) mkdir($directory, 0755, true);
        $redirect = json_encode($new, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
        $html = '<!doctype html><html lang="' . $lang . '"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Adam Drażyk</title><link rel="canonical" href="' . $domain . $new . '"><script>location.replace(' . $redirect . ' + location.search + location.hash);</script><noscript><meta http-equiv="refresh" content="0;url=' . $new . '"></noscript></head><body><a href="' . $new . '">' . $new . '</a></body></html>';
        file_put_contents($directory . 'index.html', $html);
    }
}
file_put_contents(__DIR__ . '/dist/sitemap.xml', $xml . "</urlset>\n");
