<?php
defined('ABSPATH') || exit;

add_filter('language_attributes', static function ($output) {
    return preg_replace('/lang="[^"]*"/', 'lang="vi"', $output) ?: 'lang="vi"';
});

function svat_rank_math(): bool {
    return defined('RANK_MATH_VERSION');
}

function svat_seo_vars(string $text, WP_Post $post): string {
    if (class_exists('RankMath\\Helper')) {
        return (string) \RankMath\Helper::replace_vars($text, $post);
    }
    return strtr($text, ['%title%' => get_the_title($post), '%sep%' => '–', '%sitename%' => get_bloginfo('name'), '%sitedesc%' => get_bloginfo('description')]);
}

function svat_front_page(): ?WP_Post {
    $id = get_option('show_on_front') === 'page' ? (int) get_option('page_on_front') : 0;
    $page = $id ? get_post($id) : null;
    return $page && $page->post_status === 'publish' ? $page : null;
}

add_filter('svat_ctx', static function (array $ctx) {
    if ($ctx['route'] === 'home') {
        $page = svat_front_page();
        $section = 'home';
    } else {
        $section = SVAT_SECTION_ROOTS[$ctx['route']] ?? '';
        $page = $section ? svat_section_page($section) : null;
        if ($page && ($ctx['canonical'] ?? '') !== svat_url($section)) {
            $page = null;
        }
    }
    if (!$page) {
        return $ctx;
    }
    $name = wp_strip_all_tags(get_the_title($page));
    if ($name !== '') {
        if ($section === 'home') {
            $ctx['h1'] = $name;
            $ctx['title'] = SVAT_SITE['brand'] . ' – ' . SVAT_SITE['keyword'];
        } else {
            $h1 = in_array($section, ['fixtures', 'results', 'odds'], true) ? $name . ' hôm nay ' . svat_dm(svat_day(), 'd/m/Y') : $name;
            $tail = explode(' – ', (string) ($ctx['title'] ?? ''), 2)[1] ?? '';
            $ctx['h1'] = $h1;
            $ctx['title'] = $h1 . ($tail !== '' ? " – $tail" : '');
        }
    }
    if (trim($page->post_content) !== '') {
        $ctx['page_html'] = apply_filters('the_content', $page->post_content);
    }
    if (has_excerpt($page)) {
        $ctx['desc'] = wp_strip_all_tags($page->post_excerpt);
    }
    if (($rm = trim((string) get_post_meta($page->ID, 'rank_math_title', true))) !== '') {
        $ctx['title'] = wp_strip_all_tags(svat_seo_vars($rm, $page));
    }
    if (($rm = trim((string) get_post_meta($page->ID, 'rank_math_description', true))) !== '') {
        $ctx['desc'] = wp_strip_all_tags(svat_seo_vars($rm, $page));
    }
    if (in_array('noindex', (array) get_post_meta($page->ID, 'rank_math_robots', true), true)) {
        $ctx['noindex'] = true;
    }
    if (($rm = (string) get_post_meta($page->ID, 'rank_math_facebook_image', true)) !== '') {
        $ctx['image'] = $rm;
    }
    $ctx['page_id'] = $page->ID;
    return $ctx;
});

add_filter('pre_get_document_title', static function ($title) {
    $ctx = svat_ctx();
    return $ctx['title'] ?? $title;
});

add_filter('document_title_separator', static fn () => '–');

add_filter('wp_robots', static function (array $robots) {
    $ctx = svat_ctx();
    if (($ctx && !empty($ctx['noindex'])) || is_search() || is_author() || is_date() || is_404() || is_attachment()) {
        return ['noindex' => true, 'follow' => true];
    }
    if (get_option('blog_public')) {
        $robots['index'] = true;
        $robots['follow'] = true;
        $robots['max-image-preview'] = 'large';
        $robots['max-snippet'] = '-1';
    }
    return $robots;
});

add_action('wp', static function () {
    if (svat_ctx()) {
        remove_action('wp_head', 'rel_canonical');
        remove_action('wp_head', 'wp_shortlink_wp_head');
    }
});

function svat_seo_image(?array $ctx): array {
    $video = ($ctx['route'] ?? '') === 'video' ? ($ctx['playlist']['videos'][0] ?? $ctx['videos'][0] ?? null) : null;
    $alt = (string) ($ctx['title'] ?? SVAT_SITE['brand']);
    if (!empty($ctx['image'])) {
        return ['url' => (string) $ctx['image'], 'width' => '', 'height' => '', 'type' => '', 'alt' => $alt];
    }
    if ($video) {
        return ['url' => 'https://i.ytimg.com/vi/' . ($video['video_id'] ?? $video['id']) . '/hqdefault.jpg', 'width' => 480, 'height' => 360, 'type' => 'image/jpeg', 'alt' => $alt];
    }
    return svat_share_image();
}

function svat_seo_term_url(): string {
    $link = is_category() || is_tag() || is_tax() ? get_term_link(get_queried_object()) : '';
    $paged = (int) get_query_var('paged');
    return is_string($link) && $link !== '' ? ($paged > 1 ? get_pagenum_link($paged, false) : $link) : '';
}

function svat_seo_post_desc(): string {
    if (is_category() || is_tag() || is_tax()) {
        $term = get_queried_object();
        $text = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags((string) term_description($term))));
        return $text !== '' ? wp_html_excerpt($text, 158, '…') : $term->name . ': tin tức, nhận định và soi kèo bóng đá mới nhất trên ' . get_bloginfo('name') . '.';
    }
    if (!is_singular()) {
        return is_front_page() ? (string) get_bloginfo('description') : '';
    }
    $post = get_queried_object();
    $text = has_excerpt($post) ? get_the_excerpt($post) : wp_strip_all_tags(strip_shortcodes((string) $post->post_content));
    return wp_html_excerpt(trim(preg_replace('/\s+/', ' ', $text)), 158, '…');
}

add_action('wp_head', static function () {
    $ctx = svat_ctx();
    if (svat_rank_math()) {
        if (svat_rm_data_route()) {
            $graph = svat_jsonld_graph($ctx, (string) $ctx['title'], (string) ($ctx['desc'] ?? ''), (string) ($ctx['canonical'] ?? ''));
            echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . "</script>\n";
        }
        return;
    }
    $desc = $ctx ? (string) ($ctx['desc'] ?? '') : svat_seo_post_desc();
    $title = $ctx ? (string) $ctx['title'] : wp_get_document_title();
    $url = $ctx ? (string) ($ctx['canonical'] ?? '') : (is_singular() ? (string) get_permalink() : svat_seo_term_url());
    $image = svat_seo_image($ctx);

    if ($desc) {
        printf('<meta name="description" content="%s">' . "\n", esc_attr($desc));
    }
    if ($url && ($ctx || !is_singular())) {
        printf('<link rel="canonical" href="%s">' . "\n", esc_url($url));
    }
    $og = [
        'og:locale' => 'vi_VN',
        'og:type' => $ctx ? 'website' : (is_singular('post') ? 'article' : 'website'),
        'og:site_name' => get_bloginfo('name'),
        'og:title' => $title,
        'og:description' => $desc,
        'og:url' => $url,
    ];
    foreach (array_filter($og) as $property => $content) {
        printf('<meta property="%s" content="%s">' . "\n", esc_attr($property), $property === 'og:url' ? esc_url($content) : esc_attr($content));
    }
    svat_share_tags($title, $desc, $image);

    $graph = svat_jsonld_graph($ctx, $title, $desc, $url);
    echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) . "</script>\n";
}, 2);

function svat_rm_data_route(): bool {
    return svat_rank_math() && ($ctx = svat_ctx()) && $ctx['route'] !== 'home';
}

add_filter('rank_math/frontend/title', static fn ($v) => svat_rm_data_route() ? (string) svat_ctx()['title'] : $v, 20);
add_filter('rank_math/frontend/description', static fn ($v) => svat_rm_data_route() ? (string) (svat_ctx()['desc'] ?? '') : $v, 20);
add_filter('rank_math/frontend/canonical', static fn ($v) => svat_rm_data_route() ? (string) (svat_ctx()['canonical'] ?? $v) : $v, 20);
add_filter('rank_math/opengraph/url', static fn ($v) => svat_rm_data_route() ? (string) (svat_ctx()['canonical'] ?? $v) : $v, 20);
add_filter('rank_math/opengraph/type', static fn ($v) => svat_rm_data_route() ? 'website' : $v, 20);
add_filter('rank_math/opengraph/facebook/image', static fn ($v) => svat_rm_data_route() ? svat_seo_image(svat_ctx())['url'] : $v, 20);
add_filter('rank_math/opengraph/twitter/image', static fn ($v) => svat_rm_data_route() ? svat_seo_image(svat_ctx())['url'] : $v, 20);
add_filter('rank_math/frontend/robots', static function ($robots) {
    if (svat_rm_data_route()) {
        $robots = !empty(svat_ctx()['noindex'])
            ? ['index' => 'noindex', 'follow' => 'follow']
            : ['index' => 'index', 'follow' => 'follow', 'max-snippet' => 'max-snippet:-1', 'max-image-preview' => 'max-image-preview:large'];
    }
    return $robots;
}, 20);
add_filter('rank_math/json_ld', static fn ($data) => svat_rm_data_route() ? [] : $data, 9999);

function svat_breadcrumbs(?array $ctx): array {
    $home = ['Trang chủ', home_url('/')];
    if (!$ctx) {
        return is_singular() && !is_front_page() ? [$home, [get_the_title(), get_permalink()]] : [$home];
    }
    $day_crumb = static function (string $label, string $route) use ($ctx) {
        $out = [[$label, svat_url($route)]];
        if (($ctx['day'] ?? svat_day()) !== svat_day()) {
            $out[] = [svat_dm($ctx['day'], 'd/m/Y'), $ctx['canonical']];
        }
        return $out;
    };
    $tail = match ($ctx['route']) {
        'streams' => [[svat_section_label('streams'), svat_url('streams')]],
        'stream' => [[svat_section_label('streams'), svat_url('streams')], [$ctx['event']['home']['name'] . ' vs ' . $ctx['event']['away']['name'], $ctx['canonical']]],
        'fixtures' => $day_crumb(svat_section_label('fixtures'), 'fixtures'),
        'results' => $day_crumb(svat_section_label('results'), 'results'),
        'odds' => $day_crumb(svat_section_label('odds'), 'odds'),
        'odds-live' => [[svat_section_label('odds'), svat_url('odds')], ['Kèo trực tiếp', svat_url('odds-live')]],
        'standings-index' => [[svat_section_label('standings'), svat_url('standings')]],
        'standings' => [[svat_section_label('standings'), svat_url('standings')], [svat_league_name($ctx['league']), $ctx['canonical']]],
        'leagues' => [[svat_section_label('leagues'), svat_url('leagues')]],
        'league' => [[svat_section_label('leagues'), svat_url('leagues')], [svat_league_name($ctx['league']), $ctx['canonical']]],
        'match' => [[svat_league_name($ctx['league'] + ['id' => $ctx['match']['lg']]), svat_url_league(['id' => $ctx['match']['lg']] + $ctx['league'])], [$ctx['match']['home']['name'] . ' vs ' . $ctx['match']['away']['name'], $ctx['canonical']]],
        'video' => array_filter([[svat_section_label('video'), svat_url('video')], $ctx['playlist'] ? [$ctx['playlist']['title'], $ctx['canonical']] : null]),
        default => [],
    };
    return array_merge([$home], array_values($tail));
}

function svat_jsonld_graph(?array $ctx, string $title, string $desc, string $url): array {
    $site = home_url('/');
    $graph = [
        [
            '@type' => 'WebSite',
            '@id' => $site . '#website',
            'url' => $site,
            'name' => get_bloginfo('name'),
            'description' => get_bloginfo('description') ?: 'Tỷ số trực tiếp, lịch thi đấu, kết quả, tỷ lệ kèo và bảng xếp hạng bóng đá.',
            'inLanguage' => 'vi',
            'publisher' => ['@id' => $site . '#organization'],
        ],
        array_filter([
            '@type' => 'Organization',
            '@id' => $site . '#organization',
            'name' => get_bloginfo('name'),
            'url' => $site,
            'logo' => ['@type' => 'ImageObject', 'url' => svat_brand('logo.webp'), 'width' => 464, 'height' => 120],
            'image' => get_site_icon_url(512) ?: svat_brand('favicon-512.png'),
        ]),
    ];
    $crumbs = svat_breadcrumbs($ctx);
    $page_url = $url ?: (is_front_page() ? $site : '');
    if ($page_url) {
        $graph[] = array_filter([
            '@type' => $ctx && in_array($ctx['route'], ['streams', 'fixtures', 'results', 'odds', 'leagues', 'standings-index', 'video'], true) ? 'CollectionPage' : 'WebPage',
            '@id' => $page_url . '#webpage',
            'url' => $page_url,
            'name' => $title,
            'description' => $desc ?: null,
            'inLanguage' => 'vi',
            'isPartOf' => ['@id' => $site . '#website'],
            'breadcrumb' => count($crumbs) > 1 ? ['@id' => $page_url . '#breadcrumb'] : null,
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => svat_seo_image($ctx)['url']],
        ]);
    }
    if (count($crumbs) > 1 && $page_url) {
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $page_url . '#breadcrumb',
            'itemListElement' => array_map(static fn ($c, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1]], $crumbs, array_keys($crumbs)),
        ];
    }
    if (!$ctx) {
        return $graph;
    }

    switch ($ctx['route']) {
        case 'match':
            $graph[] = svat_jsonld_event($ctx['match'], $ctx['league'] + ['id' => $ctx['match']['lg']], $ctx['canonical']);
            break;
        case 'stream':
            if ($ctx['bundle']) {
                $graph[] = svat_jsonld_event($ctx['bundle']['match'], $ctx['bundle']['league'] + ['id' => $ctx['bundle']['match']['lg']], svat_url_match($ctx['bundle']['match']));
            }
            break;
        case 'fixtures':
        case 'results':
        case 'odds':
            $matches = array_merge(...array_map(static fn ($g) => $g['matches'], $ctx['groups'] ?: [['matches' => []]]));
            $graph[] = svat_jsonld_list($ctx['canonical'], array_map(static fn ($m) => svat_jsonld_event($m, [], svat_url_match($m)), array_slice($matches, 0, 30)), count($matches));
            break;
        case 'streams':
            $matches = array_merge(...array_map(static fn ($g) => $g['matches'], $ctx['groups'] ?: [['matches' => []]]));
            if ($matches) {
                $graph[] = svat_jsonld_list($ctx['canonical'], array_map(static fn ($m) => svat_jsonld_event($m, [], svat_url_match($m)), array_slice($matches, 0, 30)), count($matches));
            }
            break;
        case 'standings':
        case 'league':
            $groups = $ctx['route'] === 'standings' ? $ctx['groups'] : $ctx['standings'];
            $rows = array_merge(...array_map(static fn ($g) => $g['rows'], $groups ?: [['rows' => []]]));
            $graph[] = [
                '@type' => 'SportsOrganization',
                '@id' => svat_url_league($ctx['league']) . '#league',
                'name' => svat_league_name($ctx['league']),
                'alternateName' => $ctx['league']['name'] ?? null,
                'sport' => 'Soccer',
                'url' => svat_url_league($ctx['league']),
                'logo' => svat_img('leagues', $ctx['league']['id']),
                'location' => svat_country_name($ctx['league']) ? ['@type' => 'Country', 'name' => svat_country_name($ctx['league'])] : null,
            ];
            if ($rows) {
                $clubs = $ctx['route'] === 'league' ? array_column($ctx['clubs'], null, 'id') : [];
                $graph[] = svat_jsonld_list($ctx['canonical'], array_map(static function ($r) use ($clubs) {
                    $c = $clubs[$r['tid']] ?? null;
                    return array_filter([
                        '@type' => 'SportsTeam',
                        'name' => $r['team']['name'],
                        'sport' => 'Soccer',
                        'logo' => svat_img('teams', $r['team']['logo'] ?: $r['team']['id']),
                        'foundingDate' => !empty($c['founded']) ? (string) $c['founded'] : null,
                        'location' => !empty($c['venue']['name']) ? ['@type' => 'StadiumOrArena', 'name' => $c['venue']['name'], 'address' => $c['venue']['city'] ?? ''] : null,
                    ]);
                }, $rows), count($rows));
            }
            break;
        case 'video':
            $videos = $ctx['playlist']['videos'] ?? array_slice($ctx['videos'], 0, 20);
            $graph[] = svat_jsonld_list($ctx['canonical'], array_map(static function ($v) {
                $id = $v['video_id'] ?? $v['id'];
                return array_filter([
                    '@type' => 'VideoObject',
                    'name' => $v['title'] ?? '',
                    'description' => $v['title'] ?? '',
                    'thumbnailUrl' => "https://i.ytimg.com/vi/$id/hqdefault.jpg",
                    'uploadDate' => $v['published_at'] ?? null,
                    'duration' => isset($v['duration']) && str_starts_with((string) $v['duration'], 'PT') ? $v['duration'] : null,
                    'embedUrl' => "https://www.youtube.com/embed/$id",
                    'contentUrl' => "https://www.youtube.com/watch?v=$id",
                ]);
            }, array_slice($videos, 0, 20)), count($videos));
            break;
    }
    return array_values(array_filter($graph));
}

function svat_jsonld_list(string $url, array $items, int $total): array {
    return [
        '@type' => 'ItemList',
        '@id' => $url . '#list',
        'numberOfItems' => $total,
        'itemListElement' => array_map(static fn ($it, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'item' => $it], $items, array_keys($items)),
    ];
}

function svat_jsonld_event(array $m, array $league, string $url): array {
    $status = match ($m['sts']) {
        'PST', 'SUSP', 'INT' => 'https://schema.org/EventPostponed',
        'CANC', 'ABD', 'AWD', 'WO' => 'https://schema.org/EventCancelled',
        default => 'https://schema.org/EventScheduled',
    };
    $team = static fn ($t) => ['@type' => 'SportsTeam', 'name' => $t['name'], 'logo' => svat_img('teams', $t['logo'] ?? $t['id'])];
    $event = array_filter([
        '@type' => 'SportsEvent',
        '@id' => $url . '#event',
        'name' => $m['home']['name'] . ' vs ' . $m['away']['name'],
        'url' => $url,
        'sport' => 'Soccer',
        'startDate' => wp_date('c', $m['ts'], svat_tz()),
        'eventStatus' => $status,
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        'homeTeam' => $team($m['home']),
        'awayTeam' => $team($m['away']),
        'competitor' => [$team($m['home']), $team($m['away'])],
        'location' => $m['venue'] ? ['@type' => 'StadiumOrArena', 'name' => $m['venue'], 'address' => $m['city'] ?: $m['venue']] : null,
        'superEvent' => !empty($league['id']) ? ['@type' => 'SportsEvent', 'name' => svat_league_name($league), 'url' => svat_url_league($league)] : null,
        'organizer' => !empty($league['id']) ? ['@type' => 'SportsOrganization', 'name' => svat_league_name($league), 'url' => svat_url_league($league)] : null,
        'image' => svat_img('teams', $m['home']['logo'] ?? $m['home']['id']),
        'description' => $m['has_score'] && $m['state'] === 'done'
            ? sprintf('%s %d-%d %s', $m['home']['name'], $m['gh'], $m['ga'], $m['away']['name'])
            : sprintf('%s gặp %s lúc %s', $m['home']['name'], $m['away']['name'], svat_time($m['ts'], 'H:i d/m/Y')),
    ]);
    return $event;
}

const SVAT_SITEMAP_MAX = 2000;


if (class_exists('WP_Sitemaps_Provider')) {
    final class SVAT_Sitemap_Provider extends WP_Sitemaps_Provider {
        public function __construct() {
            $this->name = 'svat';
            $this->object_type = 'svat';
        }

        public function get_object_subtypes() {
            return ['trang' => (object) ['name' => 'trang'], 'giai-dau' => (object) ['name' => 'giai-dau'], 'bxh' => (object) ['name' => 'bxh'], 'tran-dau' => (object) ['name' => 'tran-dau']];
        }

        public function get_url_list($page_num, $object_subtype = '') {
            return array_slice(svat_sitemap_urls((string) $object_subtype), ($page_num - 1) * SVAT_SITEMAP_MAX, SVAT_SITEMAP_MAX);
        }

        public function get_max_num_pages($object_subtype = '') {
            return max(1, (int) ceil(count(svat_sitemap_urls((string) $object_subtype)) / SVAT_SITEMAP_MAX));
        }
    }

    add_action('wp_sitemaps_init', static function (WP_Sitemaps $sitemaps) {
        $sitemaps->registry->add_provider('svat', new SVAT_Sitemap_Provider());
    });
}

if (interface_exists('RankMath\Sitemap\Providers\Provider')) {
    final class SVAT_RM_Sitemap_Provider implements \RankMath\Sitemap\Providers\Provider {
        private const TYPES = ['du-lieu' => 'trang', 'giai-dau' => 'giai-dau', 'bang-xep-hang' => 'bxh', 'tran-dau' => 'tran-dau'];

        public function handles_type($type) {
            return isset(self::TYPES[$type]);
        }

        public function get_index_links($max_entries) {
            $links = [];
            foreach (self::TYPES as $type => $key) {
                $pages = (int) ceil(count(svat_rm_sitemap_urls($key)) / max(1, (int) $max_entries));
                for ($i = 1; $i <= $pages; $i++) {
                    $links[] = ['loc' => \RankMath\Sitemap\Router::get_base_url($type . '-sitemap' . ($pages > 1 ? $i : '') . '.xml'), 'lastmod' => gmdate('c')];
                }
            }
            return $links;
        }

        public function get_sitemap_links($type, $max_entries, $current_page) {
            $max = max(1, (int) $max_entries);
            $urls = array_slice(svat_rm_sitemap_urls(self::TYPES[$type] ?? ''), (max(1, (int) $current_page) - 1) * $max, $max);
            return array_map(static fn ($u) => ['loc' => $u['loc'], 'mod' => $u['lastmod'] ?? ''], $urls);
        }
    }

    add_filter('rank_math/sitemap/providers', static function ($providers) {
        $providers[] = new SVAT_RM_Sitemap_Provider();
        return $providers;
    });
}

function svat_rm_sitemap_urls(string $key): array {
    $urls = svat_sitemap_urls($key);
    if ($key === 'trang') {
        $skip = array_merge([home_url('/')], array_map('svat_url', array_keys(SVAT_SECTIONS)));
        $urls = array_values(array_filter($urls, static fn ($u) => !in_array($u['loc'], $skip, true)));
    }
    return $urls;
}

add_filter('wp_sitemaps_add_provider', static fn ($provider, $name) => $name === 'users' ? false : $provider, 10, 2);

add_filter('wp_sitemaps_posts_query_args', static function (array $args, string $post_type) {
    if ($post_type === 'page') {
        $ids = array_merge(array_map('intval', array_values((array) get_option('svat_section_pages', []))), [(int) (svat_front_page()->ID ?? 0)]);
        $args['post__not_in'] = array_merge($args['post__not_in'] ?? [], $ids);
    }
    return $args;
}, 10, 2);

function svat_sitemap_urls(string $type): array {
    static $memo = [];
    if (isset($memo[$type])) {
        return $memo[$type];
    }
    $key = 'svat_sitemap_' . str_replace('-', '_', $type);
    $urls = get_transient($key);
    if (!is_array($urls)) {
        $urls = match ($type) {
            'trang' => svat_sitemap_pages(),
            'giai-dau' => array_map(static fn ($lg) => ['loc' => svat_url_league($lg)], array_values(svat_sitemap_rank(svat_league_catalog()))),
            'bxh' => array_map(static fn ($lg) => ['loc' => svat_url_league($lg, 'standings')], array_values(svat_sitemap_rank(svat_standings_catalog()))),
            'tran-dau' => svat_sitemap_matches(),
            default => [],
        };
        set_transient($key, $urls, $urls ? HOUR_IN_SECONDS : 5 * MINUTE_IN_SECONDS);
    }
    return $memo[$type] = $urls;
}

function svat_sitemap_rank(array $catalog): array {
    $first = array_intersect_key($catalog, (svat_active_leagues() ?? []) + SVAT_TOP_LEAGUES);
    return $first + $catalog;
}

function svat_sitemap_pages(): array {
    $now = gmdate('c');
    $urls = [['loc' => home_url('/'), 'lastmod' => $now]];
    foreach (['streams', 'fixtures', 'results', 'odds', 'odds-live', 'standings', 'leagues', 'video'] as $route) {
        $urls[] = ['loc' => svat_url($route), 'lastmod' => $now];
    }
    for ($i = 1; $i <= 7; $i++) {
        $urls[] = ['loc' => svat_url('fixtures', svat_day($i))];
        $urls[] = ['loc' => svat_url('results', svat_day(-$i))];
        if ($i <= 5) {
            $urls[] = ['loc' => svat_url('odds', svat_day($i))];
        }
    }
    foreach ((svat_feed_playlists()['items'] ?? []) as $p) {
        $urls[] = ['loc' => svat_url('video', $p['id']), 'lastmod' => $p['latest'] ? gmdate('c', strtotime($p['latest'])) : null];
    }
    return array_map('array_filter', $urls);
}

function svat_sitemap_matches(): array {
    $urls = [];
    for ($i = -3; $i <= 3; $i++) {
        $feed = svat_match_feed(svat_feed_fixtures(svat_day($i)));
        foreach ($feed['matches'] as $m) {
            if ($m['detail'] && $m['lg']) {
                $urls[$m['id']] = ['loc' => svat_url_match($m)];
            }
        }
    }
    return array_values($urls);
}

add_action('svat_content_imported', static function (array $state): void {
    $bound = (array) get_option('svat_section_pages', []);
    foreach ((array) $state['pages'] as $id) {
        $section = $id ? (string) get_post_meta((int) $id, '_svat_section', true) : '';
        if ($section !== '' && isset(SVAT_SECTIONS[$section]) && get_post_status((int) $id) === 'publish'
            && !(isset($bound[$section]) && get_post_status((int) $bound[$section]) === 'publish' && (int) $bound[$section] !== (int) $id && !svat_is_foreign((int) $bound[$section]))) {
            $bound[$section] = (int) $id;
        }
    }
    update_option('svat_section_pages', $bound, true);
});

add_filter('svat_content_state_init', static function (array $state): array {
    $state['posts'] += array_map('intval', (array) get_option('svat_seed_posts', []));
    return $state;
});

add_action('init', static fn () => add_post_type_support('page', 'excerpt'));

function svat_page_section(int $id): string {
    return (string) array_search($id, array_map('intval', (array) get_option('svat_section_pages', [])), true);
}

add_filter('display_post_states', static function (array $states, WP_Post $post) {
    if ($post->post_type === 'page' && ($section = svat_page_section($post->ID))) {
        $states['svat_section'] = 'Chuyên mục dữ liệu: ' . SVAT_SECTION_LABELS[$section];
    }
    return $states;
}, 10, 2);

add_action('admin_notices', static function () {
    $screen = function_exists('get_current_screen') ? get_current_screen() : null;
    $id = isset($_GET['post']) ? (int) $_GET['post'] : 0;
    if ($screen && $screen->base === 'post' && $id && $id === (int) (svat_front_page()->ID ?? 0)) {
        printf(
            '<div class="notice notice-info"><p><strong>Trang chủ dữ liệu.</strong> Trang chủ hiển thị dữ liệu tự động; các phần bạn sửa ở đây được đồng bộ: <b>Tiêu đề</b> → H1 và thẻ title · <b>Đoạn trích</b> → meta description · <b>Nội dung</b> → khung giới thiệu cuối trang chủ. Xem: <a href="%1$s" target="_blank">%1$s</a></p></div>',
            esc_url(home_url('/'))
        );
        return;
    }
    if (!$screen || $screen->base !== 'post' || !$id || !($section = svat_page_section($id))) {
        return;
    }
    printf(
        '<div class="notice notice-info"><p><strong>Trang chuyên mục dữ liệu: %s.</strong> Trang hiển thị dữ liệu tự động; các phần bạn sửa ở đây được đồng bộ: <b>Tiêu đề</b> → H1, breadcrumb và đầu thẻ title · <b>Đường dẫn (slug)</b> → URL chuyên mục và mọi URL con, URL cũ tự chuyển 301 · <b>Đoạn trích</b> → meta description · <b>Nội dung</b> → khung giới thiệu cuối trang. URL hiện tại: <a href="%s" target="_blank">%s</a></p></div>',
        esc_html(SVAT_SECTION_LABELS[$section]), esc_url(svat_url($section)), esc_html(svat_url($section))
    );
});


add_action('generate_before_footer', static function () {
    $ctx = svat_ctx();
    if (empty($ctx['page_html'])) return;
    echo '<div class="m7-wrap m7-seobox"><div class="m7-card m7-seobox-page">' . $ctx['page_html'] . '</div></div>';
});

// Supply Article metadata only when an SEO plugin is not managing it.
add_action('wp_head', static function () {
    if (!is_singular('post') || defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION')
        || defined('AIOSEO_VERSION') || defined('SEOPRESS_VERSION')) {
        return;
    }
    $post = get_queried_object();
    if (!$post instanceof WP_Post || post_password_required($post) || !is_post_publicly_viewable($post)) {
        return;
    }
    $url = get_permalink($post);
    $data = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        '@id' => $url . '#article',
        'mainEntityOfPage' => $url,
        'headline' => wp_strip_all_tags(get_the_title($post)),
        'datePublished' => get_the_date(DATE_W3C, $post),
        'dateModified' => get_the_modified_date(DATE_W3C, $post),
    ];
    $author = get_the_author_meta('display_name', $post->post_author);
    if ($author) {
        $data['author'] = ['@type' => 'Person', 'name' => $author];
    }
    $image = get_the_post_thumbnail_url($post, 'full');
    if ($image) {
        $data['image'] = $image;
    }
    $json = wp_json_encode($data, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json) {
        echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
    }
}, 20);
