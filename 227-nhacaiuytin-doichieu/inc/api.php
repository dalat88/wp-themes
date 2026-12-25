<?php
defined('ABSPATH') || exit;

const UTDC_TZ = 'Asia/Ho_Chi_Minh';
const UTDC_API_VERSION = '2.0.0';
const UTDC_FEED_SCHEMA = 1;
const UTDC_CACHE_MAX = 64 * MB_IN_BYTES;
const UTDC_CACHE_IDLE = 30 * DAY_IN_SECONDS;
const UTDC_ODDS_FROM = -1;
const UTDC_ODDS_TO = 7;
const UTDC_DAYS_BACK = 7;
const UTDC_DAYS_AHEAD = 62;

final class UTDC_API
{
    public static function base(): string
    {
        return trailingslashit((string) apply_filters('utdc_api_base', 'https://api.383.im/football/'));
    }

    private const PATTERN = '~^(?:live|hot|sidebar|leagues)\.json$'
        . '|^fixtures/\d{8}\.json$'
        . '|^odds/(?:\d{8}|live)\.json$'
        . '|^standings/(?:map|\d{1,6})\.json$'
        . '|^leagues/\d{1,6}/\d{4}\.json$'
        . '|^match/\d{1,6}/\d{1,10}\.json$'
        . '|^video/(?:livestream|all|live|news|playlists)\.json$~D';

    private const DONE = array('FT', 'AET', 'PEN', 'AWD', 'WO', 'CANC', 'ABD');

    private static array $memo = array();

    public static function allowed(string $path): bool
    {
        return (bool) preg_match(self::PATTERN, $path);
    }

    public static function ttl(string $path): int
    {
        if (preg_match('~^(?:live|hot|sidebar)\.json$|^odds/live\.json$|^match/|^video/livestream\.json$~', $path)) {
            return 30;
        }
        if (preg_match('~^(?:fixtures|odds)/(\d{8})\.json$~', $path, $m)) {
            $today = utdc_today('Ymd');
            if ($m[1] === $today) {
                return 30;
            }
            if ($m[1] > $today) {
                return $m[1] > utdc_today('Ymd', 2) ? 3 * HOUR_IN_SECONDS : 10 * MINUTE_IN_SECONDS;
            }
            return self::settled($path, $m[1]) ? YEAR_IN_SECONDS : HOUR_IN_SECONDS;
        }
        if ($path === 'video/all.json') {
            return MINUTE_IN_SECONDS;
        }
        if ($path === 'video/live.json' || $path === 'video/news.json') {
            return 10 * MINUTE_IN_SECONDS;
        }
        if ($path === 'video/playlists.json') {
            return HOUR_IN_SECONDS;
        }
        if (preg_match('~^(?:standings/\d+|leagues/\d+/\d+)\.json$~', $path)) {
            return 15 * MINUTE_IN_SECONDS;
        }
        return 6 * HOUR_IN_SECONDS;
    }

    private static function settled(string $path, string $day): bool
    {
        $saved = (int) @filemtime(self::file($path));
        return $day < wp_date('Ymd', $saved - DAY_IN_SECONDS, new DateTimeZone(UTDC_TZ));
    }

    public static function get(string $path)
    {
        if (isset(self::$memo[$path])) {
            return self::$memo[$path];
        }
        if (!self::allowed($path)) {
            return new WP_Error('utdc_path', 'Đường dẫn dữ liệu không hợp lệ.', array('status' => 400));
        }
        $file = self::file($path);
        $stored = self::read($file);
        self::note($path);
        if ($stored && self::fresh($path, $stored['fetched'], $stored['json'])) {
            return self::hold($path, $stored);
        }
        if ($stored && self::revalidate($path, $stored['fetched'])) {
            return self::hold($path, $stored);
        }
        $error = self::read_error($file) ?? self::limited() ?? self::down();
        if ($error) {
            return self::hold($path, self::fallback($stored, $error));
        }
        $lock = self::lock($file);
        if ($lock === null) {
            if (!$stored) {
                $stored = self::wait($file);
            }
            return self::hold($path, $stored ? $stored + array('stale' => false) : new WP_Error('utdc_busy', 'Dữ liệu đang được cập nhật.', array('status' => 503)));
        }
        $part = self::part($file);
        try {
            $response = wp_safe_remote_get(self::base() . $path, array(
                'timeout' => 8,
                'redirection' => 0,
                'limit_response_size' => 12 * MB_IN_BYTES,
                'stream' => is_resource($lock),
                'filename' => is_resource($lock) ? $part : null,
                'headers' => array('Accept' => 'application/json') + ($stored ? self::validators($file) : array()),
                'user-agent' => self::agent(),
            ));
            if (is_resource($lock) && !is_wp_error($response)) {
                $response['body'] = is_file($part) ? (string) file_get_contents($part) : '';
            }
            return self::hold($path, self::store($path, $file, $response, $stored));
        } finally {
            self::unlock($lock);
            self::drop($part);
        }
    }

    private static function finish(array $json): array
    {
        $names = (array) ($json['schema']['info'] ?? array());
        $info = self::row($names, $json['info'] ?? null);
        $day = str_replace('-', '', (string) ($info['dt'] ?? ''));
        if (!$day || in_array($info['sts'] ?? '', self::DONE, true) || (int) ($info['ts'] ?? 0) > time() - 100 * MINUTE_IN_SECONDS) {
            return $json;
        }
        $feed = self::get('fixtures/' . $day . '.json');
        if (is_wp_error($feed)) {
            return $json;
        }
        $fields = (array) ($feed['json']['schema']['matches'] ?? array());
        $at = array_search('id', $fields, true);
        foreach ($at === false ? array() : (array) ($feed['json']['matches'] ?? array()) as $line) {
            if ((int) ($line[$at] ?? 0) !== (int) $info['id']) {
                continue;
            }
            $row = self::row($fields, $line);
            if (in_array($row['sts'] ?? '', self::DONE, true)) {
                $final = array_intersect_key($row, array_flip(array('sts', 'stl', 'gh', 'ga', 'hth', 'hta', 'el', 'ex')));
                $json['info'] = array_values(array_merge($info, array_intersect_key($final, $info)));
            }
            break;
        }
        return $json;
    }

    private static function hold(string $path, $value)
    {
        if (str_starts_with($path, 'match/') && is_array($value)) {
            $value['json'] = self::finish((array) $value['json']);
        }
        if (self::heavy($path)) {
            foreach (array_keys(self::$memo) as $key) {
                if (self::heavy((string) $key)) {
                    unset(self::$memo[$key]);
                }
            }
        }
        return self::$memo[$path] = $value;
    }

    private static function heavy(string $path): bool
    {
        return (bool) preg_match('~^(?:odds|fixtures)/\d{8}\.json$~', $path);
    }

    private static function part(string $file): string
    {
        return $file . '.' . wp_generate_password(6, false) . '.part';
    }

    private static function agent(): string
    {
        return 'Nhà Cái Uy Tín Đối Chiếu/' . UTDC_API_VERSION . ' (WordPress)';
    }

    public static function stamp(string $path): array
    {
        if (!self::allowed($path)) {
            return array(0, false);
        }
        $file = self::file($path);
        $at = is_file($file) ? (int) filemtime($file) : 0;
        return array($at, $at && $at + self::ttl($path) > time());
    }

    public static function prefetch(array $paths): void
    {
        self::fetch_many($paths, false);
    }

    private static function fetch_many(array $paths, bool $background): void
    {
        $jobs = array();
        foreach (array_unique($paths) as $path) {
            if (!self::allowed($path) || (!$background && isset(self::$memo[$path]))) {
                continue;
            }
            $file = self::file($path);
            $at = is_file($file) ? (int) filemtime($file) : 0;
            $json = $at && str_starts_with($path, 'match/') ? (self::read($file)['json'] ?? null) : null;
            $usable = $at && ($background ? self::fresh($path, $at, $json) : self::usable($path, $at) || self::fresh($path, $at, $json));
            if (!$usable) {
                $jobs[] = $path;
            }
        }
        foreach (array_chunk($jobs, 8) as $chunk) {
            self::fetch_chunk($chunk, $background);
        }
    }

    private static function fetch_chunk(array $paths, bool $background): void
    {
        $requests = array();
        $locks = array();
        $parts = array();
        foreach ($paths as $path) {
            $file = self::file($path);
            if (self::read_error($file) || self::limited() || self::down()) {
                continue;
            }
            $lock = self::lock($file);
            if (!is_resource($lock)) {
                continue;
            }
            $locks[$path] = $lock;
            $parts[$path] = self::part($file);
            $requests[$path] = array(
                'url' => self::base() . $path,
                'headers' => array('Accept' => 'application/json', 'User-Agent' => self::agent()) + (is_file($file) ? self::validators($file) : array()),
                'options' => array('filename' => $parts[$path]),
            );
        }
        if (!$requests) {
            return;
        }
        try {
            _wp_http_get_object();
            $responses = \WpOrg\Requests\Requests::request_multiple($requests, array(
                'timeout' => 8,
                'connect_timeout' => 4,
                'follow_redirects' => false,
                'verify' => ABSPATH . WPINC . '/certificates/ca-bundle.crt',
                'complete' => static function ($response): void {
                    if ($response instanceof \WpOrg\Requests\Response) {
                        $response->raw = '';
                        $response->body = '';
                    }
                },
            ));
            foreach ($requests as $path => $request) {
                $response = $responses[$path] ?? null;
                $normal = $response instanceof \WpOrg\Requests\Response
                    ? array('response' => array('code' => (int) $response->status_code), 'body' => is_file($parts[$path]) ? (string) file_get_contents($parts[$path]) : '', 'headers' => $response->headers)
                    : new WP_Error('utdc_http', 'transport');
                unset($responses[$path], $response);
                self::drop($parts[$path]);
                $file = self::file($path);
                if ($background && !is_wp_error($normal) && $normal['response']['code'] === 304) {
                    self::renew($file);
                    continue;
                }
                $result = self::store($path, $file, $normal, self::read($file));
                unset($normal);
                if (!$background && !is_file($file)) {
                    self::hold($path, $result);
                }
                unset($result);
            }
        } catch (\Throwable $e) {
        } finally {
            array_map(array(self::class, 'unlock'), $locks);
            array_map(array(self::class, 'drop'), $parts);
        }
    }

    public static function fails(string $path): bool
    {
        $feed = self::get($path);
        return is_wp_error($feed) && (int) (((array) $feed->get_error_data())['status'] ?? 0) !== 404;
    }

    public static function forget(string $path): void
    {
        unset(self::$memo[$path]);
    }

    public static function row(array $fields, $row): array
    {
        if (!is_array($row)) {
            return array();
        }
        $out = array();
        foreach ($fields as $i => $name) {
            $out[$name] = $row[$i] ?? null;
        }
        return $out;
    }

    public static function rows(array $fields, $rows): array
    {
        return is_array($rows) ? array_map(fn ($r) => self::row($fields, $r), array_values($rows)) : array();
    }

    private static array $deferred = array();

    private static array $asked = array();

    private static function fresh(string $path, int $fetched, ?array $json = null): bool
    {
        return $fetched + self::life($path, $json) > time();
    }

    private static function life(string $path, ?array $json): int
    {
        if ($json === null || !str_starts_with($path, 'match/')) {
            return self::ttl($path);
        }
        $info = self::row((array) ($json['schema']['info'] ?? array()), $json['info'] ?? null);
        $ts = (int) ($info['ts'] ?? 0);
        if (in_array($info['sts'] ?? '', self::DONE, true) && $ts < time() - 3 * HOUR_IN_SECONDS) {
            return YEAR_IN_SECONDS;
        }
        return $ts > time() + 3 * HOUR_IN_SECONDS ? 10 * MINUTE_IN_SECONDS : self::ttl($path);
    }

    private static function keep(string $path): int
    {
        $ttl = self::ttl($path);
        if ($ttl <= MINUTE_IN_SECONDS) {
            return 30 * MINUTE_IN_SECONDS;
        }
        return $ttl === HOUR_IN_SECONDS ? 5 * HOUR_IN_SECONDS : $ttl + DAY_IN_SECONDS;
    }

    private static function usable(string $path, int $fetched): bool
    {
        return $fetched + self::keep($path) > time();
    }

    private static function revalidate(string $path, int $fetched): bool
    {
        if (!self::usable($path, $fetched)) {
            return false;
        }
        self::$deferred[$path] = true;
        return true;
    }

    private static function note(string $path): void
    {
        if (!has_action('shutdown', array(self::class, 'flush_deferred'))) {
            add_action('shutdown', array(self::class, 'flush_deferred'), PHP_INT_MAX);
        }
        if (self::ttl($path) <= MINUTE_IN_SECONDS) {
            self::$asked[$path] = time();
        }
        if (self::$page !== null && count(self::$read) < 30 && !preg_match('~^match/~', $path)) {
            self::$read[self::relative($path)] = true;
        }
    }

    private static ?string $page = null;

    private static array $read = array();

    public static function open_page(): void
    {
        $no_page = is_admin() || wp_doing_cron() || ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' || isset($_GET['rest_route']);
        $first = strtok(trim(utdc_request_path(), '/'), '/');
        if ($no_page || $first === rest_get_url_prefix() || str_contains((string) $first, '.')) {
            return;
        }
        self::$page = (string) $first;
        $pages = self::pages();
        $paths = array_map(array(self::class, 'absolute'), (array) ($pages[self::$page] ?? apply_filters('utdc_api_page_feeds', array(), self::$page)));
        if ($paths) {
            self::prefetch($paths);
        }
    }

    private static function close_page(): void
    {
        if (self::$page === null || !self::$read || is_404()) {
            return;
        }
        $read = array_keys(self::$read);
        $read = self::$page === '' ? $read : array_values(array_filter($read, fn ($path) => !preg_match('~^(?:standings|leagues)/\d~', $path)));
        $pages = self::pages();
        if (array_diff($read, (array) ($pages[self::$page] ?? array()))) {
            $pages = array(self::$page => $read) + $pages;
            @file_put_contents(self::dir() . '/_pages.json', wp_json_encode(array_slice($pages, 0, 40, true), JSON_UNESCAPED_SLASHES), LOCK_EX);
        }
    }

    private static function pages(): array
    {
        $file = self::dir() . '/_pages.json';
        $pages = is_file($file) ? json_decode((string) @file_get_contents($file), true) : null;
        return is_array($pages) ? $pages : array();
    }

    private static function relative(string $path): string
    {
        $today = new DateTimeImmutable(utdc_today());
        return (string) preg_replace_callback('~(?<=/)\d{8}(?=\.json$)~', fn ($m) => '{' . $today->diff(new DateTimeImmutable($m[0]))->format('%r%a') . '}', $path);
    }

    private static function absolute(string $path): string
    {
        return (string) preg_replace_callback('~\{(-?\d+)\}~', fn ($m) => utdc_today('Ymd', (int) $m[1]), $path);
    }

    public static function flush_deferred(): void
    {
        utdc_finish_request();
        ignore_user_abort(true);
        self::close_page();
        $paths = array_keys(self::$deferred);
        self::$deferred = array();
        $used = self::in_use(30 * MINUTE_IN_SECONDS);
        $mark = self::dir() . '/_warm';
        if (!is_file($mark) || (int) filemtime($mark) + MINUTE_IN_SECONDS <= time()) {
            @touch($mark);
            $paths = array_merge($paths, $used);
        }
        if ($paths) {
            self::fetch_many($paths, true);
        }
    }

    public static function warm(int $window = DAY_IN_SECONDS): void
    {
        self::fetch_many(self::in_use($window), true);
    }

    private static function in_use(int $window): array
    {
        $file = self::dir() . '/_used.json';
        $known = is_file($file) ? json_decode((string) @file_get_contents($file), true) : null;
        $known = is_array($known) ? $known : array();
        $used = self::$asked + $known;
        if (array_filter(self::$asked, fn ($at, $path) => $at > ($known[$path] ?? 0) + 5 * MINUTE_IN_SECONDS, ARRAY_FILTER_USE_BOTH)) {
            $used = array_filter($used, fn ($at, $path) => $at > time() - DAY_IN_SECONDS && self::ttl((string) $path) <= MINUTE_IN_SECONDS, ARRAY_FILTER_USE_BOTH);
            arsort($used);
            $used = array_slice($used, 0, 24, true);
            @file_put_contents($file, wp_json_encode($used, JSON_UNESCAPED_SLASHES), LOCK_EX);
        }
        return array_map('strval', array_keys(array_filter($used, fn ($at, $path) => $at > time() - $window && self::ttl((string) $path) <= MINUTE_IN_SECONDS, ARRAY_FILTER_USE_BOTH)));
    }

    private static function decode(string $path, string $body): ?array
    {
        if (!preg_match('~^odds/\d~', $path) || ($at = self::members($body, (int) strspn($body, " \t\r\n"))) === null || !isset($at['odds'])) {
            $json = json_decode($body, true);
            return is_array($json) ? $json : null;
        }
        $rows = array_values(array_intersect(array('v', 'o', 'b', 'bo'), (array) apply_filters('utdc_feed_odds_keep', array('v', 'o'))));
        $json = array();
        foreach ($at as $key => [$from, $to]) {
            if ($key !== 'odds' && ($key !== 'bookmaker_index' || in_array('b', $rows, true))) {
                $json[$key] = json_decode(substr($body, $from, $to - $from), true);
            }
        }
        $keep = array();
        foreach (array_merge(array('s'), $rows) as $row) {
            $markets = (array) apply_filters('utdc_feed_odds_markets', array('mw', 'ah', 'ou'), $row);
            $keep[$row] = array_flip(array_intersect_key(array_flip((array) ($json['schema']['odds']['v'] ?? array())), array_flip($markets)));
        }
        $pick = static function ($row, string $kind) use ($keep): array {
            if (!is_array($row)) {
                return array();
            }
            $row = array_intersect_key($row, $keep[$kind]) + array_fill(0, $row ? max(array_keys($row)) + 1 : 0, null);
            ksort($row);
            return $row;
        };
        $json['odds'] = array();
        foreach ((array) self::members($body, $at['odds'][0]) as $fid => [$from, $to]) {
            $o = json_decode(substr($body, $from, $to - $from), true);
            if (!is_array($o)) {
                continue;
            }
            $match = array('s' => $pick($o['s'] ?? null, 's'));
            foreach ($rows as $row) {
                $match[$row] = ($row === 'b' || $row === 'bo')
                    ? array_map(fn ($x) => $pick($x, $row), is_array($o[$row] ?? null) ? $o[$row] : array())
                    : $pick($o[$row] ?? null, $row);
            }
            $json['odds'][$fid] = $match;
        }
        return $json;
    }

    private static function members(string $s, int $i): ?array
    {
        $n = strlen($s);
        if (($s[$i] ?? '') !== '{') {
            return null;
        }
        $out = array();
        $i++;
        while ($i < $n) {
            $i += strspn($s, " \t\r\n,", $i);
            if (($s[$i] ?? '') === '}') {
                return $out;
            }
            if (($s[$i] ?? '') !== '"' || ($end = self::string_end($s, $i)) === null) {
                return null;
            }
            $key = (string) json_decode(substr($s, $i, $end - $i + 1));
            $i = $end + 1;
            $i += strspn($s, " \t\r\n:", $i);
            if (($to = self::value_end($s, $i)) === null) {
                return null;
            }
            $out[$key] = array($i, $to);
            $i = $to;
        }
        return null;
    }

    private static function string_end(string $s, int $i): ?int
    {
        $n = strlen($s);
        for ($j = $i + 1; $j < $n; $j++) {
            $j += strcspn($s, '"\\', $j);
            if (($s[$j] ?? '') === '\\') {
                $j++;
                continue;
            }
            return $j < $n ? $j : null;
        }
        return null;
    }

    private static function value_end(string $s, int $i): ?int
    {
        $c = $s[$i] ?? '';
        if ($c === '"') {
            $end = self::string_end($s, $i);
            return $end === null ? null : $end + 1;
        }
        if ($c !== '{' && $c !== '[') {
            return $i + strcspn($s, ',}]', $i);
        }
        $n = strlen($s);
        $depth = 0;
        for ($j = $i; $j < $n; $j++) {
            $j += strcspn($s, '"{}[]', $j);
            $c = $s[$j] ?? '';
            if ($c === '"') {
                if (($j = self::string_end($s, $j)) === null) {
                    return null;
                }
            } elseif ($c === '{' || $c === '[') {
                $depth++;
            } elseif ($c === '}' || $c === ']') {
                if (--$depth === 0) {
                    return $j + 1;
                }
            }
        }
        return null;
    }

    private static array $ids = array();

    public static function season(int $league, int $season, int $like = 0): string
    {
        if (in_array($league, array(340, 637, 341, 831), true)) {
            $shift = $season > 2023 ? -1 : 0;
        } elseif (in_array($league, array(39, 2, 140, 135, 78, 61, 3, 848, 40, 88, 94), true)) {
            $shift = 1;
        } else {
            $shift = self::shift($league, $like ?: $season);
        }
        $from = $season + min(0, $shift);
        return $shift ? $from . '/' . substr((string) ($from + 1), 2) : (string) $season;
    }

    private static function shift(int $league, int $season): int
    {
        $known = (array) get_transient('utdc_season_shift');
        $key = $league . '-' . $season;
        if (isset($known[$key])) {
            return (int) $known[$key];
        }
        $feed = self::get("leagues/$league/$season.json");
        $meta = is_wp_error($feed) ? array() : (array) ($feed['json']['meta'] ?? array());
        $start = (string) ($meta['start'] ?? '');
        if ($start === '') {
            return 0;
        }
        $first = (int) substr($start, 0, 4);
        $last = (int) substr((string) ($meta['end'] ?? ''), 0, 4);
        $split = $last === $season + 1 || (($meta['league_type'] ?? '') === 'League' && (int) substr($start, 5, 2) >= 7);
        $known[$key] = $first === $season - 1 ? -1 : (int) ($first === $season && $split);
        set_transient('utdc_season_shift', $known, 30 * DAY_IN_SECONDS);
        return $known[$key];
    }

    public static function remember(int $mid, int $lid): void
    {
        if ($mid > 0 && $lid > 0 && !isset(self::$ids[$mid])) {
            if (!self::$ids) {
                add_action('shutdown', array(self::class, 'save_ids'), PHP_INT_MAX - 1);
            }
            self::$ids[$mid] = $lid;
        }
    }

    public static function league_of(int $mid): int
    {
        if (isset(self::$ids[$mid])) {
            return self::$ids[$mid];
        }
        $map = self::read_ids(self::ids_file($mid));
        return (int) ($map[$mid] ?? 0);
    }

    public static function save_ids(): void
    {
        $shards = array();
        foreach (self::$ids as $mid => $lid) {
            $shards[self::ids_file($mid)][$mid] = $lid;
        }
        foreach ($shards as $file => $pairs) {
            $known = self::read_ids($file);
            if (!array_diff_assoc($pairs, $known)) {
                continue;
            }
            $fh = @fopen($file, 'c+');
            if (!$fh) {
                continue;
            }
            if (flock($fh, LOCK_EX)) {
                $map = json_decode((string) stream_get_contents($fh), true);
                $map = (is_array($map) ? $map : array());
                foreach ($pairs as $mid => $lid) {
                    $map[$mid] = $lid;
                }
                ftruncate($fh, 0);
                rewind($fh);
                fwrite($fh, (string) wp_json_encode($map));
                fflush($fh);
                flock($fh, LOCK_UN);
            }
            fclose($fh);
        }
        self::$ids = array();
    }

    private static function ids_file(int $mid): string
    {
        return self::sub('map') . '/idmap_' . intdiv($mid, 50000) . '.json';
    }

    private static function read_ids(string $file): array
    {
        static $cache = array();
        if (!array_key_exists($file, $cache)) {
            $map = is_file($file) ? json_decode((string) @file_get_contents($file), true) : null;
            $cache[$file] = is_array($map) ? $map : array();
        }
        return $cache[$file];
    }

    public static function gc(): void
    {
        $now = time();
        $live = array();
        foreach ((array) glob(self::dir() . '/*/*') as $f) {
            $name = basename($f);
            $group = basename(dirname($f));
            $age = $now - (int) @filemtime($f);
            $old = match (pathinfo($name, PATHINFO_EXTENSION)) {
                'json' => self::expired($group, $name, $age),
                'lock' => $age > 10 * MINUTE_IN_SECONDS,
                'err', 'tmp', 'part' => $age > HOUR_IN_SECONDS,
                'v' => !is_file(substr($f, 0, -2)) || self::ttl(str_replace('_', '/', substr($name, 0, -2))) >= YEAR_IN_SECONDS,
                default => $name !== 'index.html',
            };
            if ($old) {
                @unlink($f);
            } elseif ($group !== 'map' && str_ends_with($name, '.json')) {
                $live[$f] = array($now - $age, (int) @filesize($f));
            }
        }
        $total = array_sum(array_column($live, 1));
        if ($total > UTDC_CACHE_MAX) {
            uasort($live, fn ($a, $b) => $a[0] <=> $b[0]);
            foreach ($live as $f => [, $size]) {
                if ($total <= UTDC_CACHE_MAX * 0.8) {
                    break;
                }
                @unlink($f);
                @unlink($f . '.v');
                $total -= $size;
            }
        }
    }

    private static function expired(string $group, string $name, int $age): bool
    {
        if (preg_match('/^(fixtures|odds)_(\d{8})\.json$/', $name, $m)) {
            $tz = new DateTimeZone(UTDC_TZ);
            $day = DateTimeImmutable::createFromFormat('!Ymd', $m[2], $tz);
            if (!$day) {
                return true;
            }
            $diff = (int) (new DateTimeImmutable('today', $tz))->diff($day)->format('%r%a');
            return $m[1] === 'odds' ? $diff < UTDC_ODDS_FROM || $diff > UTDC_ODDS_TO : $diff < -UTDC_DAYS_BACK || $diff > UTDC_DAYS_AHEAD || $age > UTDC_CACHE_IDLE;
        }
        return match ($group) {
            'map' => false,
            'live', 'video' => $age > DAY_IN_SECONDS,
            default => $age > UTDC_CACHE_IDLE,
        };
    }

    private static function dir(): string
    {
        static $dir = null;
        if ($dir !== null) {
            return $dir;
        }
        $dir = WP_CONTENT_DIR . '/cache/' . UTDC_STORE . '/data-' . substr(wp_hash('utdc-cache-dir'), 0, 12);
        if (!is_dir($dir) && wp_mkdir_p($dir)) {
            @file_put_contents($dir . '/index.html', '');
        }
        if (!is_file($dir . '/.htaccess')) {
            @file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n");
        }
        if (!is_file($dir . '/schema-' . self::schema())) {
            self::reschema($dir);
        }
        return $dir;
    }

    private static function schema(): string
    {
        static $schema = null;
        return $schema ??= (string) apply_filters('utdc_feed_schema', (string) UTDC_FEED_SCHEMA);
    }

    private static function reschema(string $dir): void
    {
        $old = (array) glob($dir . '/schema-*');
        if ($old || self::schema() !== '1') {
            foreach ((array) glob($dir . '/*/*.{json,err,v,tmp}', GLOB_BRACE) as $f) {
                if (basename(dirname($f)) !== 'map') {
                    @unlink($f);
                }
            }
            foreach ($old as $f) {
                @unlink($f);
            }
        }
        @file_put_contents($dir . '/schema-' . self::schema(), '');
    }

    public static function release(): void
    {
        self::$memo = array();
    }

    public static function flush(): void
    {
        self::$memo = array();
        foreach ((array) glob(self::dir() . '/*/*.{json,err,lock,tmp,part,v}', GLOB_BRACE) as $f) {
            @unlink($f);
        }
    }

    public static function probe(): array
    {
        $key = 'utdc_probe_' . md5(self::base());
        $hit = get_transient($key);
        if (is_array($hit)) {
            return $hit;
        }
        $res = wp_safe_remote_get(self::base() . 'leagues.json', array('timeout' => 8, 'redirection' => 0, 'limit_response_size' => 12 * MB_IN_BYTES));
        $code = is_wp_error($res) ? 0 : (int) wp_remote_retrieve_response_code($res);
        $json = $code === 200 ? json_decode(wp_remote_retrieve_body($res), true) : null;
        $out = is_array($json) && isset($json['meta'])
            ? array(true, 'Kết nối tốt: nguồn dữ liệu trả về danh sách giải đấu hợp lệ.')
            : array(false, 'Không đọc được dữ liệu từ địa chỉ này (' . (is_wp_error($res) ? $res->get_error_message() : 'HTTP ' . $code) . '). Kiểm tra lại đường dẫn.');
        set_transient($key, $out, 5 * MINUTE_IN_SECONDS);
        return $out;
    }

    private static function group(string $path): string
    {
        return match (true) {
            (bool) preg_match('~^(?:live|hot|sidebar)\.json$|^odds/live\.json$~', $path) => 'live',
            str_starts_with($path, 'fixtures/') => 'lich',
            str_starts_with($path, 'odds/') => 'keo',
            str_starts_with($path, 'match/') => 'tran',
            str_starts_with($path, 'standings/') => 'bxh',
            str_starts_with($path, 'video/') => 'video',
            default => 'giai',
        };
    }

    private static function file(string $path): string
    {
        return self::sub(self::group($path)) . '/' . str_replace('/', '_', substr($path, 0, -5)) . '.json';
    }

    private static function sub(string $group): string
    {
        static $made = array();
        $dir = self::dir() . '/' . $group;
        if (!isset($made[$group])) {
            $made[$group] = is_dir($dir) || wp_mkdir_p($dir);
        }
        return $dir;
    }

    private static function read(string $file): ?array
    {
        if (!is_file($file)) {
            return null;
        }
        $json = json_decode((string) file_get_contents($file), true);
        if (!is_array($json)) {
            return null;
        }
        return array('json' => $json, 'fetched' => (int) filemtime($file), 'stale' => false);
    }

    private static function read_error(string $file): ?string
    {
        $err = $file . '.err';
        if (!is_file($err)) {
            return null;
        }
        [$until, $code] = array_pad(explode('|', (string) file_get_contents($err), 2), 2, '503');
        if ((int) $until > time()) {
            return $code;
        }
        @unlink($err);
        return null;
    }

    private static function drop(string $file): void
    {
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private static function renew(string $file): void
    {
        @touch($file);
        self::drop($file . '.err');
    }

    private static function validators(string $file): array
    {
        $v = is_file($file . '.v') ? explode("\n", (string) @file_get_contents($file . '.v'), 2) : array();
        return array_filter(array('If-None-Match' => trim($v[0] ?? ''), 'If-Modified-Since' => trim($v[1] ?? '')));
    }

    private static function store(string $path, string $file, $response, ?array $stored)
    {
        $code = is_wp_error($response) ? 0 : (int) wp_remote_retrieve_response_code($response);
        $failed = $code === 0 || $code >= 500;
        if ($code === 304 && $stored) {
            self::renew($file);
            self::pulse(true);
            return array('json' => $stored['json'], 'fetched' => time(), 'stale' => false);
        }
        if ($code === 200) {
            $json = self::decode($path, wp_remote_retrieve_body($response));
            if (is_array($json) && !isset($json['error']) && (isset($json['meta']) || isset($json['events']) || isset($json['items']))) {
                $json = (array) apply_filters('utdc_feed_slim', $json, $path, $stored['json'] ?? array());
                $tmp = $file . '.' . wp_generate_password(6, false) . '.tmp';
                if (@file_put_contents($tmp, wp_json_encode($json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) !== false) {
                    @rename($tmp, $file);
                }
                $etag = (string) wp_remote_retrieve_header($response, 'etag');
                $modified = (string) wp_remote_retrieve_header($response, 'last-modified');
                if ($etag !== '' || $modified !== '') {
                    @file_put_contents($file . '.v', $etag . "\n" . $modified);
                } else {
                    self::drop($file . '.v');
                }
                self::drop($file . '.err');
                self::pulse(true);
                return array('json' => $json, 'fetched' => time(), 'stale' => false);
            }
            $code = 502;
        }
        $backoff = match (true) {
            $code === 404 => 5 * MINUTE_IN_SECONDS,
            $code === 429 => 5 * MINUTE_IN_SECONDS,
            default => 20,
        };
        @file_put_contents($file . '.err', (time() + $backoff) . '|' . ($code ?: 503));
        if ($code === 429) {
            @file_put_contents(self::dir() . '/_limited', (string) (time() + $backoff));
        }
        self::pulse(!$failed);
        return self::fallback($stored, (string) ($code ?: 503));
    }

    private static function pulse(bool $alive): void
    {
        $mark = self::dir() . '/_error';
        if ($alive) {
            self::drop($mark);
            return;
        }
        @file_put_contents($mark, time() . "\n", FILE_APPEND | LOCK_EX);
        $recent = array_filter(explode("\n", (string) @file_get_contents($mark)), static fn ($at) => (int) $at > time() - 30);
        if (count($recent) >= 4) {
            @file_put_contents(self::dir() . '/_down', (string) (time() + MINUTE_IN_SECONDS));
            self::drop($mark);
        }
    }

    private static function limited(): ?string
    {
        $f = self::dir() . '/_limited';
        return is_file($f) && (int) @file_get_contents($f) > time() ? '429' : null;
    }

    private static function down(): ?string
    {
        $f = self::dir() . '/_down';
        return is_file($f) && (int) @file_get_contents($f) > time() ? '503' : null;
    }

    private static function fallback(?array $stored, string $code)
    {
        if ($stored) {
            $stored['stale'] = true;
            return $stored;
        }
        $status = (int) $code === 404 ? 404 : 503;
        $message = $status === 404 ? 'Chưa có dữ liệu cho lựa chọn này.' : 'Nguồn dữ liệu tạm thời gián đoạn.';
        return new WP_Error('utdc_source', $message, array('status' => $status));
    }

    private static function lock(string $file)
    {
        $handle = @fopen($file . '.lock', 'c');
        if (!$handle) {
            return true;
        }
        if (!flock($handle, LOCK_EX | LOCK_NB)) {
            fclose($handle);
            return null;
        }
        return $handle;
    }

    private static function unlock($handle): void
    {
        if (is_resource($handle)) {
            $file = (string) (stream_get_meta_data($handle)['uri'] ?? '');
            flock($handle, LOCK_UN);
            fclose($handle);
            @unlink($file);
        }
    }

    private static function wait(string $file): ?array
    {
        $deadline = microtime(true) + 8;
        while (microtime(true) < $deadline) {
            usleep(150000);
            clearstatcache(true, $file);
            if ($stored = self::read($file)) {
                return $stored;
            }
        }
        return null;
    }
}


add_filter('cron_schedules', function ($s) {
    $s['utdc_6h'] = array('interval' => 6 * HOUR_IN_SECONDS, 'display' => 'Mỗi 6 giờ');
    $s['utdc_5m'] = array('interval' => 5 * MINUTE_IN_SECONDS, 'display' => 'Mỗi 5 phút');
    return $s;
});
add_action('utdc_cache_gc', array('UTDC_API', 'gc'));
add_action('utdc_api_warm', function () {
    UTDC_API::warm();
});
add_action('init', function () {
    if (!utdc_is_active()) {
        return;
    }
    $next = wp_get_scheduled_event('utdc_cache_gc');
    if (!$next || $next->schedule !== 'utdc_6h') {
        wp_clear_scheduled_hook('utdc_cache_gc');
        wp_schedule_event(time() + HOUR_IN_SECONDS, 'utdc_6h', 'utdc_cache_gc');
    }
    if (!wp_next_scheduled('utdc_api_warm')) {
        wp_schedule_event(time(), 'utdc_5m', 'utdc_api_warm');
    }
});
add_action('wp_loaded', array('UTDC_API', 'open_page'));
add_action('shutdown', array('UTDC_API', 'release'), 0);
add_action('switch_theme', 'utdc_cache_purge');
add_action('after_switch_theme', function () {
    add_action('shutdown', function () {
        utdc_finish_request();
        ignore_user_abort(true);
        $today = utdc_today('Ymd');
        $yesterday = utdc_today('Ymd', -1);
        $feeds = array('leagues.json', 'standings/map.json', 'live.json', 'sidebar.json', 'hot.json', 'video/livestream.json', 'video/all.json', "fixtures/$today.json", "fixtures/$yesterday.json", "odds/$today.json");
        UTDC_API::prefetch((array) apply_filters('utdc_api_first_feeds', $feeds));
    }, PHP_INT_MAX - 2);
});

function utdc_cache_purge(): void
{
    global $wpdb;
    wp_clear_scheduled_hook('utdc_cache_gc');
    wp_clear_scheduled_hook('utdc_api_warm');
    foreach (array('utdc', 'utdcc') as $p) {
        foreach (array('_transient_', '_transient_timeout_') as $t) {
            $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like($t . $p . '_') . '%'));
        }
    }
    if (wp_cache_supports('flush_group')) {
        wp_cache_flush_group('transient');
    }
    $root = WP_CONTENT_DIR . '/cache/' . UTDC_STORE;
    if (is_dir($root)) {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $f) {
            $f->isDir() ? @rmdir($f->getPathname()) : @unlink($f->getPathname());
        }
        @rmdir($root);
    }
}

function utdc_today(string $format = 'Y-m-d', int $offset_days = 0): string
{
    return (new DateTimeImmutable('now', new DateTimeZone(UTDC_TZ)))->modify(($offset_days >= 0 ? '+' : '') . $offset_days . ' days')->format($format);
}

function utdc_time(int $ts, string $format = 'H:i'): string
{
    return wp_date($format, $ts, new DateTimeZone(UTDC_TZ));
}

function utdc_finish_request(): bool
{
    if (function_exists('fastcgi_finish_request')) {
        return fastcgi_finish_request();
    }
    if (function_exists('litespeed_finish_request')) {
        return litespeed_finish_request();
    }
    flush();
    return false;
}

add_filter('utdc_admin_source', fn () => array('url' => UTDC_API::base(), 'probe' => array('UTDC_API', 'probe'), 'flush' => array('UTDC_API', 'flush')));
