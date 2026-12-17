<?php
function site_language(): string {
    $lang = getenv('SITE_LANG') ?: 'pl';
    return in_array($lang, ['pl', 'en', 'szl'], true) ? $lang : 'pl';
}

function site_messages(): array {
    static $messages;
    if ($messages === null) $messages = require __DIR__ . '/' . site_language() . '.php';
    return $messages;
}

function tr(string $key): string {
    $messages = site_messages();
    if (!array_key_exists($key, $messages)) {
        throw new RuntimeException('Missing translation: ' . $key);
    }
    return $messages[$key];
}

function t(string $key): string {
    return htmlspecialchars(tr($key), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function site_url(string $route, ?string $lang = null): string {
    $lang ??= site_language();
    return ($lang === 'pl' ? '' : '/' . $lang) . $route;
}

function site_set_route(string $route): void {
    $GLOBALS['siteRoute'] = $route;
    ob_start('site_render_page');
}

function site_route(): string {
    return $GLOBALS['siteRoute'] ?? '/';
}

function site_render_page(string $html): string {
    $styleVersion = substr(hash_file('sha256', dirname(__DIR__) . '/style.css'), 0, 12);
    $html = str_replace('href="/style.css"', 'href="/style.css?v=' . $styleVersion . '"', $html);
    return preg_replace_callback('~<script\b[^>]*>.*?</script>~is', static fn($match) => site_compile_js($match[0]), $html);
}

function site_compile_js(string $source): string {
    return preg_replace_callback('/@@([a-z0-9_]+)@@/', static function ($match) {
        return strtr(tr($match[1]), [
            '\\' => '\\\\', "'" => '\u0027', '"' => '\u0022',
            '`' => '\u0060', '$' => '\u0024', '<' => '\u003C',
            '>' => '\u003E', '&' => '\u0026', "\r" => '\r', "\n" => '\n',
            "\u{2028}" => '\u2028', "\u{2029}" => '\u2029',
        ]);
    }, $source);
}

function site_plural_key(int $number, string $prefix): string {
    if ($number === 1) return $prefix . '_one';
    if (site_language() === 'en') return $prefix . '_many';
    return $number % 10 >= 2 && $number % 10 <= 4 && !in_array($number % 100, [12, 13, 14], true)
        ? $prefix . '_few' : $prefix . '_many';
}

function site_head(): void {
    $domain = 'https://adamdrazyk.pl';
    echo '<link rel="canonical" href="' . $domain . site_url(site_route()) . '">' . PHP_EOL;
    foreach (['pl', 'en', 'szl'] as $lang) {
        echo '<link rel="alternate" hreflang="' . $lang . '" href="' . $domain . site_url(site_route(), $lang) . '">' . PHP_EOL;
    }
    echo '<link rel="alternate" hreflang="x-default" href="' . $domain . site_url(site_route(), 'pl') . '">' . PHP_EOL;
}
