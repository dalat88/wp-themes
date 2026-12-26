<?php
defined('ABSPATH') || exit;

const MD_SPORTS = array(
    'football' => 'Bóng đá',
    'basketball' => 'Bóng rổ',
    'tennis' => 'Quần vợt',
    'volleyball' => 'Bóng chuyền',
    'esports' => 'Esports',
    'combat_sports' => 'Võ thuật',
    'american_football' => 'Bóng bầu dục Mỹ',
    'rugby' => 'Bóng bầu dục',
    'baseball' => 'Bóng chày',
    'formula1' => 'Đua xe F1',
    'caulong' => 'Cầu lông',
    'bongban' => 'Bóng bàn',
    'ice_hockey' => 'Khúc côn cầu',
);

final class MD_Video
{
    private array $j;

    public function __construct(array $json)
    {
        $this->j = $json;
    }

    public function events(): array
    {
        $out = array();
        foreach ((array) ($this->j['events'] ?? array()) as $raw) {
            if (is_array($raw) && ($e = $this->event($raw + (array) ($this->j['defaults'] ?? array())))) {
                $out[] = $e;
            }
        }
        return $out;
    }

    private function event(array $e): ?array
    {
        if (empty($e['id']) || empty($e['ts'])) {
            return null;
        }
        $sport = (string) ($this->j['types'][(string) ($e['ty'] ?? '')] ?? 'football');
        $league = $this->object('league', $e['lg'] ?? null, 'leagues');
        $home = $this->team($e['tm']['h'] ?? null);
        $away = $this->team($e['tm']['a'] ?? null);
        if ($sport !== 'football' && preg_match('~phi tiêu|\bPDC\b~iu', implode(' ', array($home['name'], $away['name'], $league['name'] ?? '')))) {
            return null;
        }
        if ($sport === 'rugby' && preg_match('~\b(?:NHL|NFL|NCAA)\b~', (string) ($league['name'] ?? ''), $known)) {
            $sport = $known[0] === 'NHL' ? 'ice_hockey' : 'american_football';
        }
        $code = strtoupper((string) ($e['st'] ?? 'NS'));
        $streams = array();
        foreach ((array) ($e['bl'] ?? array()) as $b) {
            if (!is_array($b)) {
                continue;
            }
            $known = (array) ($this->j['commentators'][(string) ($b['id'] ?? '')] ?? array());
            $b += $known;
            $url = $this->url($b['pc'] ?? null) ?: $this->url($b['mb'] ?? null);
            $streams[] = array(
                'name' => trim((string) ($b['name'] ?? '')),
                'url' => $url && preg_match('~\.m3u8(?:\?|$)~', $url) ? $url : '',
            );
        }
        $score = is_array($e['sc']['ft'] ?? null) && count($e['sc']['ft']) === 2 && array_filter($e['sc']['ft']) ? array_map('intval', $e['sc']['ft']) : null;
        return array(
            'id' => preg_replace('/[^A-Za-z0-9_-]/', '', (string) $e['id']),
            'ts' => (int) $e['ts'],
            'sport' => $sport,
            'sport_label' => MD_SPORTS[$sport] ?? ucfirst(str_replace('_', ' ', $sport)),
            'league' => array(
                'name' => trim((string) ($league['name'] ?? '')),
                'logo' => $this->image('league', $league['logo'] ?? null),
                'color' => preg_match('/^#[0-9a-f]{6}$/i', (string) ($league['color'] ?? '')) ? $league['color'] : '',
            ),
            'home' => $home,
            'away' => $away,
            'code' => $code,
            'status' => (string) ($this->j['statuses'][$code] ?? $code),
            'live' => in_array($code, array('LIVE', '1H', '2H', 'HT'), true),
            'done' => in_array($code, array('FT', 'PEND'), true),
            'score' => $score,
            'views' => (int) ($e['vw'] ?? 0),
            'hot' => !empty($e['ht']) || !empty($e['hp']),
            'streams' => $streams,
        );
    }

    private function team($ref): array
    {
        $t = $this->object('team', $ref, 'teams');
        return array('name' => trim((string) ($t['name'] ?? '')) ?: '—', 'logo' => $this->image('team', $t['logo'] ?? null));
    }

    private function object(string $kind, $ref, string $table): array
    {
        $obj = is_array($ref) ? $ref : (is_int($ref) || ctype_digit((string) $ref) ? (array) ($this->j[$table][(string) $ref] ?? array()) : array());
        return $obj + (array) ($this->j['object_defaults'][$kind] ?? array());
    }

    private function image(string $group, $ref): string
    {
        if (!is_array($ref) || count($ref) !== 2 || $ref[0] === 'u') {
            return $this->url($ref);
        }
        [$host_key, $prefix] = array_pad((array) ($this->j['image_paths'][$group][(string) $ref[0]] ?? array()), 2, null);
        return $host_key === null ? '' : $this->safe(($this->j['hosts'][(string) $host_key] ?? '') . $prefix . $ref[1]);
    }

    private function url($ref): string
    {
        if (!is_array($ref) || ($ref[0] ?? '') !== 'u' || !isset($ref[1], $ref[2])) {
            return '';
        }
        return $this->safe(($this->j['hosts'][(string) $ref[1]] ?? '') . $ref[2]);
    }

    private function safe(string $url): string
    {
        $host = wp_parse_url($url, PHP_URL_HOST);
        if (!$host || !str_starts_with($url, 'https://')) {
            return '';
        }
        foreach ((array) ($this->j['hosts'] ?? array()) as $declared) {
            if (wp_parse_url((string) $declared, PHP_URL_HOST) === $host) {
                return $url;
            }
        }
        return '';
    }
}

function md_streams_live()
{
    $feed = MD_API::get('video/livestream.json');
    if (is_wp_error($feed)) {
        return $feed;
    }
    $events = (new MD_Video($feed['json']))->events();
    usort($events, fn ($a, $b) => array(!array_filter(array_column($b['streams'], 'url')), $b['hot'], $b['views']) <=> array(!array_filter(array_column($a['streams'], 'url')), $a['hot'], $a['views']));
    return $events;
}

function md_streams_schedule()
{
    $feed = MD_API::get('video/all.json');
    if (is_wp_error($feed)) {
        return $feed;
    }
    $events = array_values(array_filter((new MD_Video($feed['json']))->events(), fn ($e) => !$e['done'] && !$e['live']));
    usort($events, fn ($a, $b) => $a['ts'] <=> $b['ts']);
    return $events;
}

function md_stream_img(string $url, string $alt, int $size): string
{
    // Upstream refused these images. Preserve the team name and use the bundled placeholder.
    if ($url !== '' && in_array(basename((string) wp_parse_url($url, PHP_URL_PATH)), array(
        '3800f094b0bb8ac1e4ad737b9adf27f505f2dfc3d7ec49cf373c1bdf48.webp',
        'VOID_Masters_2026.jpg',
        'big_1792261121Jon3i.png',
        '250px-Incheon_Heungkuk_Life_Pink_Spiders_logo.png',
    ), true)) {
        $url = '';
    }
    if ($url && str_contains($url, '/_next/image')) {
        $url = preg_replace('/([?&]w=)\d+/', '${1}' . ($size > 48 ? 256 : 96), $url);
    }
    $anon = '';
    if ($url && wp_parse_url($url, PHP_URL_HOST) === 'upload.wikimedia.org') {
        $url = strtok($url, '?');
        $anon = ' crossorigin="anonymous"';
    }
    return sprintf(
        '<img class="md-shot md-shot-stream" src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async" referrerpolicy="no-referrer"%s>',
        esc_url($url ?: MD_Media::placeholder('teams')),
        esc_attr($alt),
        $size,
        $size,
        $anon
    );
}

function md_stream_url(array $e): string
{
    $slug = trim(substr(md_slug($e['home']['name'] . ' ' . md_match_join() . ' ' . $e['away']['name']), 0, 80), '-') ?: 'video';
    return home_url('/' . MD_PATHS['stream'] . '/' . $slug . '-' . $e['id'] . '/');
}

function md_stream_card(array $e, bool $active = false): string
{
    $sources = array_values(array_filter(array_map(fn ($s) => $s['url'] ? array('n' => $s['name'] ?: 'Nguồn', 'u' => $s['url']) : null, $e['streams'])));
    $title = $e['home']['name'] . ' vs ' . $e['away']['name'];
    return sprintf(
        '<a class="md-streamcard%s" href="%s" data-stream-id="%s" data-sources="%s" data-title="%s" data-league="%s" data-sport="%s"%s>'
        . '<span class="md-streamcard-high"><i class="md-streamcard-inplay">LIVE</i><span>%s</span><small>%s</small></span>'
        . '<span class="md-streamcard-rivals"><span>%s<b>%s</b></span><em>%s</em><span>%s<b>%s</b></span></span>'
        . '<span class="md-streamcard-data"><span>%s%s</span><b class="md-streamcard-onward">%s</b></span></a>',
        ($active ? ' md-at-active' : '') . ($sources ? '' : ' md-at-off'),
        esc_url(md_stream_url($e)),
        esc_attr($e['id']),
        esc_attr(wp_json_encode($sources, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)),
        esc_attr($title),
        esc_attr($e['league']['name']),
        esc_attr($e['sport']),
        $active ? ' aria-current="page"' : '',
        esc_html($e['sport_label']),
        esc_html($e['league']['name']),
        md_stream_img($e['home']['logo'], 'Logo ' . $e['home']['name'], 28),
        esc_html($e['home']['name']),
        $e['score'] ? esc_html($e['score'][0] . ' - ' . $e['score'][1]) : 'vs',
        md_stream_img($e['away']['logo'], 'Logo ' . $e['away']['name'], 28),
        esc_html($e['away']['name']),
        md_icon('live'),
        esc_html($sources ? 'BLV ' . implode(' · ', array_column($sources, 'n')) : 'Chưa có tín hiệu'),
        $active ? 'Đang xem' : ($sources ? 'Xem ▸' : '')
    );
}

function md_guide_row(array $e, bool $active = false): string
{
    $names = array_filter(array_column($e['streams'], 'name'));
    return sprintf(
        '<li class="md-manual-tier%s" data-d="%s" data-sport="%s"><time>%s</time><a class="md-manual-rivals" href="%s"><span><b>%s</b>%s</span><i>VS</i><span>%s<b>%s</b></span></a><span class="md-manual-championship"><span class="md-manual-token">%s</span>%s<span>%s</span></span><span class="md-manual-host">%s</span></li>',
        $active ? ' md-at-active' : '',
        esc_attr(md_time($e['ts'], 'Y-m-d')),
        esc_attr($e['sport']),
        esc_html(md_time($e['ts'])),
        esc_url(md_stream_url($e)),
        esc_html($e['home']['name']),
        md_stream_img($e['home']['logo'], 'Logo ' . $e['home']['name'], 24),
        md_stream_img($e['away']['logo'], 'Logo ' . $e['away']['name'], 24),
        esc_html($e['away']['name']),
        esc_html($e['sport_label']),
        $e['league']['logo'] ? md_stream_img($e['league']['logo'], 'Logo ' . $e['league']['name'], 18) : '',
        esc_html($e['league']['name']),
        esc_html($names ? 'BLV ' . implode(', ', $names) : '')
    );
}
