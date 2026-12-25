<?php
defined('ABSPATH') || exit;

final class S235_Feed
{
    private const GROUPS = array(
        'football' => '~^football/(?:(?:live|hot|sidebar|leagues)\.json|(?:fixtures|odds)/\d{8}\.json|standings/\d{1,6}\.json|leagues/\d{1,6}/\d{4}\.json|match/\d{1,6}/\d{1,10}\.json)$~D',
        'market' => '~^football/odds/live\.json$~D',
        'video' => '~^football/video/(?:all|live|news|playlists)\.json$~D',
    );

    private const TIMEOUT = 7;
    private const MAX_BYTES = 12582912;
    private const ALWAYS = 31536000;

    private static array $memo = array();
    private static array $later = array();

    public static function allowed(string $path): bool
    {
        foreach (S235_SITE['feeds'] as $group) {
            if (isset(self::GROUPS[$group]) && preg_match(self::GROUPS[$group], $path)) {
                return true;
            }
        }
        return false;
    }

    public static function ttl(string $path): int
    {
        if (preg_match('~/(\d{4})(\d{2})(\d{2})\.json$~', $path, $m)) {
            $day = "$m[1]-$m[2]-$m[3]";
            if ($day === s235_day()) {
                return str_starts_with($path, 'sports/') ? 120 : 45;
            }
            if ($day > s235_day()) {
                return $day > s235_day(2) ? 3 * HOUR_IN_SECONDS : 15 * MINUTE_IN_SECONDS;
            }
            return self::settled($path, $day) ? self::ALWAYS : 20 * MINUTE_IN_SECONDS;
        }
        if (str_starts_with($path, 'lottery/')) {
            return self::lottery_ttl($path);
        }
        return match (true) {
            $path === 'football/odds/live.json' => 25,
            (bool) preg_match('~^football/(?:live\.json|match/)~', $path) => 45,
            $path === 'football/hot.json', $path === 'football/sidebar.json' => 2 * MINUTE_IN_SECONDS,
            $path === 'football/leagues.json' => 12 * HOUR_IN_SECONDS,
            $path === 'football/video/playlists.json' => 6 * HOUR_IN_SECONDS,
            default => 20 * MINUTE_IN_SECONDS,
        };
    }

    private static function settled(string $path, string $day): bool
    {
        $saved = (int) @filemtime(self::file($path));
        return $day < s235_time('Y-m-d', $saved - DAY_IN_SECONDS);
    }

    private static function lottery_ttl(string $path): int
    {
        if (preg_match('~^lottery/vietlott/[a-z0-9]+/\d+~', $path)) {
            return 30 * DAY_IN_SECONDS;
        }
        $now = (int) s235_time('G') * 60 + (int) s235_time('i');
        $draws = $now >= 15 * 60 + 30 && $now <= 18 * 60 + 50;
        if ($path === 'lottery/live.json') {
            return $draws ? 20 : 5 * MINUTE_IN_SECONDS;
        }
        if (preg_match('~/(?:keno|bingo18|index)\.json$~', $path)) {
            return $now >= 365 && $now <= 1325 ? 60 : 20 * MINUTE_IN_SECONDS;
        }
        return $draws ? 2 * MINUTE_IN_SECONDS : 20 * MINUTE_IN_SECONDS;
    }

    public static function get(string $path): array
    {
        if (isset(self::$memo[$path])) {
            return self::$memo[$path];
        }
        if (!self::allowed($path)) {
            return self::pack('missing');
        }
        $file = self::file($path);
        $age = self::age($file);
        if ($age !== null && $age < self::life($path, $file)) {
            return self::keep($path, self::read($file, 'ok'));
        }
        if ($age !== null && $age < max(30 * MINUTE_IN_SECONDS, 4 * self::ttl($path))) {
            self::later($path);
            return self::keep($path, self::read($file, 'ok'));
        }
        self::fetch(array($path));
        return self::$memo[$path] ?? self::keep($path, self::settle($file));
    }

    public static function many(array $paths): void
    {
        $need = array();
        foreach (array_unique($paths) as $path) {
            if (isset(self::$memo[$path]) || !self::allowed($path)) {
                continue;
            }
            $file = self::file($path);
            $age = self::age($file);
            if ($age === null || $age >= max(self::life($path, $file), 30 * MINUTE_IN_SECONDS, 4 * self::ttl($path))) {
                $need[] = $path;
            }
        }
        foreach (array_chunk($need, 8) as $chunk) {
            self::fetch($chunk);
        }
    }

    public static function refresh(array $paths, int $older): int
    {
        $need = array_values(array_filter(array_unique($paths), fn ($path) => self::allowed($path) && (self::age(self::file($path)) ?? PHP_INT_MAX) >= $older));
        foreach (array_chunk($need, 8) as $chunk) {
            self::fetch($chunk);
            foreach ($chunk as $path) {
                unset(self::$memo[$path]);
            }
        }
        return count($need);
    }

    public static function drop(string $path): void
    {
        unset(self::$memo[$path]);
    }

    private static function pack(string $state, array $data = array(), int $at = 0): array
    {
        return array('state' => $state, 'data' => $data, 'at' => $at);
    }

    private static function finish(array $data): array
    {
        $over = array('FT', 'AET', 'PEN', 'AWD', 'WO', 'CANC', 'ABD');
        $names = (array) ($data['schema']['info'] ?? array());
        if (!$names || count($names) !== count((array) ($data['info'] ?? array()))) {
            return $data;
        }
        $info = array_combine($names, $data['info']);
        $day = str_replace('-', '', (string) ($info['dt'] ?? ''));
        if (!$day || in_array($info['sts'] ?? '', $over, true) || (int) ($info['ts'] ?? 0) > time() - 100 * MINUTE_IN_SECONDS) {
            return $data;
        }
        $feed = self::get('football/fixtures/' . $day . '.json')['data'];
        $fields = (array) ($feed['schema']['matches'] ?? array());
        $at = array_search('id', $fields, true);
        foreach ($at === false ? array() : (array) ($feed['matches'] ?? array()) as $line) {
            if ((int) ($line[$at] ?? 0) !== (int) $info['id']) {
                continue;
            }
            $row = array_combine($fields, array_slice(array_pad($line, count($fields), ''), 0, count($fields)));
            if (in_array($row['sts'] ?? '', $over, true)) {
                $final = array_intersect_key($row, array_flip(array('sts', 'stl', 'gh', 'ga', 'hth', 'hta', 'el', 'ex')));
                $data['info'] = array_values(array_merge($info, array_intersect_key($final, $info)));
            }
            break;
        }
        return $data;
    }

    private static function keep(string $path, array $result): array
    {
        if (str_starts_with($path, 'football/match/') && $result['data']) {
            $result['data'] = self::finish($result['data']);
        }
        if (preg_match('~^football/(?:leagues/|fixtures/|odds/|match/)|^(?:e?sports)/~', $path)) {
            $heavy = array_filter(array_keys(self::$memo), fn ($k) => preg_match('~^football/(?:leagues/|fixtures/|odds/|match/)|^(?:e?sports)/~', $k));
            if (count($heavy) > 3) {
                unset(self::$memo[reset($heavy)]);
            }
        }
        return self::$memo[$path] = $result;
    }

    private static function file(string $path): string
    {
        return s235_cache_dir('data/' . dirname($path)) . '/' . basename($path);
    }

    private static function age(string $file): ?int
    {
        clearstatcache(true, $file);
        return is_file($file) ? max(0, time() - (int) filemtime($file)) : null;
    }

    private static function life(string $path, string $file): int
    {
        if (str_starts_with($path, 'football/match/')) {
            $data = self::read($file, 'ok')['data'];
            $at = (int) ($data['info'][1] ?? 0);
            $status = (string) ($data['info'][14] ?? '');
            if ($at && $at < time() - 4 * HOUR_IN_SECONDS && in_array($status, array('FT', 'AET', 'PEN', 'AWD', 'WO', 'CANC'), true)) {
                return 30 * DAY_IN_SECONDS;
            }
            if ($at && $at < time() - 6 * HOUR_IN_SECONDS) {
                return 6 * HOUR_IN_SECONDS;
            }
            return $at > time() + 3 * HOUR_IN_SECONDS ? 15 * MINUTE_IN_SECONDS : self::ttl($path);
        }
        return self::ttl($path);
    }

    private static function read(string $file, string $state): array
    {
        $data = json_decode((string) @file_get_contents($file), true);
        return is_array($data) ? self::pack($state, $data, (int) @filemtime($file)) : self::pack('error');
    }

    private static function settle(string $file): array
    {
        if (is_file($file)) {
            return self::read($file, 'stale');
        }
        return self::pack(is_file($file . '.none') ? 'missing' : 'error');
    }

    private static function later(string $path): void
    {
        if (!self::$later) {
            add_action('shutdown', array(self::class, 'flush'), PHP_INT_MAX);
        }
        self::$later[$path] = true;
    }

    public static function flush(): void
    {
        if (function_exists('fastcgi_finish_request')) {
            fastcgi_finish_request();
        } elseif (function_exists('litespeed_finish_request')) {
            litespeed_finish_request();
        }
        self::$memo = array();
        foreach (array_chunk(array_keys(self::$later), 8) as $chunk) {
            self::fetch($chunk);
            self::$memo = array();
        }
    }

    private static function paused(string $file): bool
    {
        $none = self::age($file . '.none');
        $fail = self::age($file . '.fail');
        $down = self::age(s235_cache_dir('data') . '/down');
        return ($none !== null && $none < 15 * MINUTE_IN_SECONDS) || ($fail !== null && $fail < 45) || ($down !== null && $down < 30);
    }

    private static function fetch(array $paths): void
    {
        $jobs = array();
        $locks = array();
        foreach ($paths as $path) {
            $file = self::file($path);
            if (self::paused($file)) {
                continue;
            }
            $lock = @fopen($file . '.lock', 'c');
            if ($lock && !flock($lock, LOCK_EX | LOCK_NB)) {
                fclose($lock);
                self::wait($file);
                continue;
            }
            $locks[$path] = $lock;
            $jobs[$path] = array(
                'url' => S235_HOST . $path,
                'headers' => array('Accept' => 'application/json', 'User-Agent' => S235_STORE . '/' . S235_VERSION),
            );
        }
        if (!$jobs) {
            return;
        }
        _wp_http_get_object();
        $answers = array();
        try {
            $answers = \WpOrg\Requests\Requests::request_multiple($jobs, array(
                'timeout' => self::TIMEOUT,
                'connect_timeout' => 4,
                'follow_redirects' => false,
                'max_bytes' => self::MAX_BYTES,
                'verify' => ABSPATH . WPINC . '/certificates/ca-bundle.crt',
            ));
        } catch (\Throwable $e) {
            $answers = array();
        }
        $failed = 0;
        foreach (array_keys($jobs) as $path) {
            $answer = $answers[$path] ?? null;
            unset($answers[$path]);
            $failed += self::store($path, $answer) ? 0 : 1;
            unset($answer);
            if ($locks[$path]) {
                @unlink(self::file($path) . '.lock');
                flock($locks[$path], LOCK_UN);
                fclose($locks[$path]);
            }
        }
        if ($failed >= 3 && $failed === count($jobs)) {
            @touch(s235_cache_dir('data') . '/down');
        }
    }

    private static function wait(string $file): void
    {
        for ($i = 0; $i < 25 && !is_file($file) && is_file($file . '.lock'); $i++) {
            usleep(120000);
            clearstatcache(true, $file);
            clearstatcache(true, $file . '.lock');
        }
    }

    private static function store(string $path, $answer): bool
    {
        $file = self::file($path);
        $code = $answer instanceof \WpOrg\Requests\Response ? (int) $answer->status_code : 0;
        if ($code === 404) {
            @touch($file . '.none');
            return true;
        }
        $day = preg_match('~^football/odds/\d{8}\.json$~D', $path) === 1;
        $data = $code === 200 ? ($day && str_contains((string) $answer->body, '"odds":') ? s235_price_day((string) $answer->body) : json_decode(str_replace(array('&apos;', '&#39;', '&#039;'), "'", (string) $answer->body), true)) : null;
        if (!is_array($data) || (array_key_exists('ok', $data) && array_key_exists('error', $data))) {
            @touch($file . '.fail');
            return false;
        }
        $data = $day ? $data : self::slim($path, $data);
        if (isset($data['price']) && !empty($data['info'][0])) {
            s235_price_keep((int) $data['info'][0], (int) $data['info'][1], $data['price']);
        }
        $tmp = $file . '.' . bin2hex(random_bytes(4)) . '.tmp';
        $json = wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (@file_put_contents($tmp, $json) !== false) {
            @rename($tmp, $file);
            foreach (array('.none', '.fail') as $mark) {
                if (is_file($file . $mark)) {
                    @unlink($file . $mark);
                }
            }
            clearstatcache(true, $file);
        }
        self::keep($path, self::pack('ok', $data, time()));
        return true;
    }

    private static function slim(string $path, array $data): array
    {
        unset($data['_cap'], $data['_lm'], $data['lm']);
        if (preg_match('~^football/leagues/\d~', $path)) {
            $used = array();
            foreach ((array) ($data['fixtures'] ?? array()) as $row) {
                $used[$row[11] ?? 0] = $used[$row[12] ?? 0] = 1;
            }
            $data['teams'] = array_intersect_key((array) ($data['teams'] ?? array()), $used);
            unset($data['venues'], $data['coverage']);
        } elseif (str_starts_with($path, 'football/match/')) {
            $data['price'] = s235_price_book($data);
            unset($data['odds'], $data['odds_prematch'], $data['related'], $data['related_mini'], $data['standings'], $data['odds_best'], $data['event_notes']);
        } elseif ($path === 'football/odds/live.json') {
            $data = s235_price_live($data, self::read(self::file($path), 'ok')['data']);
        } elseif (str_starts_with($path, 'esports/')) {
            unset($data['players'], $data['indexes'], $data['details'], $data['timelines'], $data['charts'], $data['meta']['sections'], $data['meta']['api_errors']);
        } elseif (preg_match('~^lottery/region/~', $path)) {
            $data['items'] = array_slice((array) ($data['items'] ?? array()), 0, 365);
        }
        return $data;
    }

    public static function sweep(): void
    {
        $root = WP_CONTENT_DIR . '/cache/' . S235_STORE . '/data';
        if (!is_dir($root)) {
            return;
        }
        $files = array();
        $total = 0;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS)) as $f) {
            $name = $f->getFilename();
            if ($name === 'index.html' || !$f->isFile()) {
                continue;
            }
            $old = time() - $f->getMTime();
            if ($old > (preg_match('~\.(?:none|fail|lock|tmp)$|^down$~', $name) ? DAY_IN_SECONDS : 21 * DAY_IN_SECONDS)) {
                @unlink($f->getPathname());
                continue;
            }
            $files[$f->getPathname()] = array($f->getMTime(), $f->getSize());
            $total += $f->getSize();
        }
        asort($files);
        foreach ($files as $path => [, $size]) {
            if ($total <= 64 * MB_IN_BYTES) {
                break;
            }
            $total -= $size;
            @unlink($path);
        }
    }
}

add_action('s235_sweep', array(S235_Feed::class, 'sweep'));
add_action('init', function () {
    if (s235_is_active() && !wp_next_scheduled('s235_sweep')) {
        wp_schedule_event(time() + HOUR_IN_SECONDS, 'daily', 's235_sweep');
    }
});

function s235_rows(array $fields, $rows): array
{
    $out = array();
    foreach (is_array($rows) ? $rows : array() as $row) {
        if (is_array($row)) {
            $line = array();
            foreach ($fields as $i => $name) {
                $line[$name] = $row[$i] ?? '';
            }
            $out[] = $line;
        }
    }
    return $out;
}

function s235_list(array $items, array $feed): array
{
    $state = $feed['state'];
    return array('items' => $items, 'state' => $state === 'ok' && !$items ? 'empty' : $state, 'at' => $feed['at']);
}

if (is_admin()) {
    add_filter('s235_admin_source', fn () => array(
        'url' => S235_HOST,
        'probe' => function (): array {
            $feed = S235_Feed::get(str_replace('{day}', str_replace('-', '', s235_day()), S235_SITE['probe']));
            return match ($feed['state']) {
                'ok' => array(true, 'Đọc được, bản lưu lúc ' . s235_time('H:i d/m', $feed['at']) . '.'),
                'stale' => array(false, 'Nguồn đang lỗi, trang dùng bản lưu lúc ' . s235_time('H:i d/m', $feed['at']) . '.'),
                'missing' => array(false, 'Nguồn trả lời là chưa có dữ liệu này.'),
                default => array(false, 'Không đọc được nguồn.'),
            };
        },
        'flush' => function (): void {
            $root = WP_CONTENT_DIR . '/cache/' . S235_STORE;
            if (is_dir($root)) {
                foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $f) {
                    $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname());
                }
            }
        },
    ));
}

add_action('template_redirect', function () {
    if (!is_front_page()) {
        return;
    }
    S235_Feed::many(array_map(fn ($path) => preg_replace_callback('/\{(-?\d+)\}/', fn ($m) => str_replace('-', '', s235_day((int) $m[1])), $path), S235_SITE['warm']['feeds']));
}, 6);
