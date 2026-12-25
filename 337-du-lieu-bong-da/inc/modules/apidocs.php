<?php
defined('ABSPATH') || exit;

const S191_ROUTES = array(
    'football/live.json' => array('football', 'Các trận đang đá', '45 giây', 'Mảng matches theo schema.matches, kèm bảng tra leagues và teams.'),
    'football/hot.json' => array('football', 'Trận đáng chú ý sắp tới', '2 phút', 'Cùng cấu trúc với live, trường hs là độ quan tâm.'),
    'football/fixtures/{Ymd}.json' => array('football', 'Lịch và kết quả của một ngày', '45 giây', 'Ngày viết liền tám chữ số theo giờ Việt Nam.'),
    'football/leagues.json' => array('football', 'Danh mục giải', '12 giờ', 'Mảng d, mỗi dòng là một giải.'),
    'football/leagues/{id}/{mùa}.json' => array('football', 'Toàn bộ lịch một mùa giải', '20 phút', 'Gồm fixtures, rounds, teams và topscorers.'),
    'football/standings/{id}.json' => array('football', 'Bảng xếp hạng các mùa', '20 phút', 'Nhóm theo seasons, rồi theo bảng.'),
    'football/match/{giải}/{trận}.json' => array('football', 'Chi tiết một trận', '45 giây', 'Diễn biến, đội hình, số liệu, đối đầu và phong độ.'),
    'football/odds/{Ymd}.json' => array('football', 'Giá trước trận theo ngày', '15 phút', 'Khoá là id trận, dùng để quy đổi xác suất.'),
    'football/video/live.json' => array('football', 'Video mới đăng', '20 phút', 'Mã video YouTube, tiêu đề và thời lượng.'),
    'sports/{Ymd}.json' => array('sports', 'Nhiều môn trong một ngày', '2 phút', 'Khoá data chia theo môn, mỗi môn có số trận c và danh sách it.'),
    'esports/{Ymd}.json' => array('esports', 'Trận thể thao điện tử', '45 giây', 'Trận tham chiếu tới actors, leagues, series và tournaments.'),
    'lottery/region/mb.json' => array('lottery', 'Kết quả xổ số theo miền', '5 phút', 'Thay mb bằng mt hoặc mn.'),
);

function s191_api_fill(string $path): string
{
    $league = (int) S191_SITE['top_leagues'][0];
    $hot = str_contains($path, '{trận}') ? (s191_fb_hot(1)['items'][0] ?? null) : null;
    return strtr($path, array('{Ymd}' => str_replace('-', '', s191_day()), '{id}' => (string) $league, '{mùa}' => str_contains($path, '{mùa}') ? (string) s191_fb_season($league) : '', '{giải}' => (string) ($hot['league']['id'] ?? $league), '{trận}' => (string) ($hot['id'] ?? '')));
}

function s191_api_trim($value, int $depth = 0)
{
    if (!is_array($value)) {
        return is_string($value) && mb_strlen($value) > 90 ? mb_substr($value, 0, 90) . '…' : $value;
    }
    $list = array_is_list($value);
    $keep = $depth === 0 ? 10 : ($list && !is_array(reset($value)) ? 40 : 2);
    $out = array_map(fn ($v) => $depth > 5 ? (is_array($v) ? '…' : $v) : s191_api_trim($v, $depth + 1), array_slice($value, 0, $keep, true));
    return $list ? array_values($out) : $out;
}

function s191_api_routes(): array
{
    return array_filter(S191_ROUTES, fn ($r) => in_array($r[0], S191_SITE['feeds'], true));
}

function s191_view_api_docs(array $args, string $tail): ?array
{
    $routes = s191_api_routes();
    $slugs = array();
    foreach (array_keys($routes) as $path) {
        $slugs[s191_slug((string) preg_replace('~\{[^}]+\}|\.json~u', '', str_replace('/', ' ', $path)))] = $path;
    }
    if ($tail !== '' && !isset($slugs[$tail])) {
        return null;
    }
    $key = s191_view()['key'] ?: s191_view_key('api-docs');
    $nav = '';
    foreach ($slugs as $slug => $path) {
        $nav .= '<li><a href="' . esc_url(s191_view_link($key, (string) $slug)) . '"' . ($slug === $tail ? ' aria-current="page"' : '') . '><code>' . esc_html($path) . '</code><span>' . esc_html($routes[$path][1]) . '</span></a></li>';
    }
    $nav = '<ul class="s191-routes">' . $nav . '</ul>';
    if ($tail === '') {
        return array('html' => $nav, 'ttl' => 3600);
    }
    $path = $slugs[$tail];
    [, $name, $fresh, $note] = $routes[$path];
    return array('title' => $name, 'lead' => $note, 'html' => '<div class="s191-api"><div>' . s191_api_sample($path) . '</div><aside>' . s191_numbers(array(array('Phương thức', 'GET'), array('Định dạng', 'JSON, UTF-8'), array('Nên làm mới sau', $fresh), array('Múi giờ', 'UTC+7'))) . $nav . '</aside></div>', 'ttl' => 300);
}

function s191_api_sample(string $path): string
{
    $real = s191_api_fill($path);
    $feed = S191_Feed::get($real);
    $size = $feed['data'] ? strlen((string) wp_json_encode($feed['data'])) : 0;
    $json = $feed['data'] ? wp_json_encode(s191_api_trim($feed['data']), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '';
    return '<div class="s191-cipher"><p><b>GET</b> <code>' . esc_html(S191_HOST . $real) . '</code>' . ($json !== '' ? '<button type="button" data-copy>Chép JSON</button>' : '') . '</p>' . ($json !== '' ? '<pre tabindex="0"><code>' . esc_html($json) . '</code></pre><p class="s191-guideline">Mẫu đã rút gọn, đọc lúc ' . s191_time('H:i:s d/m/Y', $feed['at']) . '. Dữ liệu đủ khoảng ' . s191_number($size / 1024) . ' KB.</p>' : s191_none($feed, 'Nguồn chưa có dữ liệu cho đường dẫn này.')) . '</div>';
}

function s191_view_schema(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $words = array('id' => 'Mã trận', 'ts' => 'Giờ đá, giây Unix', 'dt' => 'Ngày đá, giờ Việt Nam', 'tm' => 'Giờ đá', 'p1' => 'Mốc bắt đầu hiệp 1', 'p2' => 'Mốc bắt đầu hiệp 2', 'rf' => 'Trọng tài', 'lg' => 'Mã giải', 'ss' => 'Mùa giải', 'rd' => 'Vòng đấu', 'std' => 'Giải có bảng xếp hạng', 'h' => 'Mã đội nhà', 'a' => 'Mã đội khách', 'hw' => 'Đội nhà dẫn hoặc thắng', 'aw' => 'Đội khách dẫn hoặc thắng', 'gh' => 'Bàn đội nhà', 'ga' => 'Bàn đội khách', 'hth' => 'Bàn đội nhà hiệp 1', 'hta' => 'Bàn đội khách hiệp 1', 'fth' => 'Bàn đội nhà sau 90 phút', 'fta' => 'Bàn đội khách sau 90 phút', 'eth' => 'Bàn đội nhà hiệp phụ', 'eta' => 'Bàn đội khách hiệp phụ', 'pnh' => 'Luân lưu đội nhà', 'pna' => 'Luân lưu đội khách', 'stl' => 'Trạng thái đầy đủ', 'sts' => 'Mã trạng thái', 'el' => 'Phút thi đấu', 'ex' => 'Phút bù giờ', 'vid' => 'Sân đấu', 'hs' => 'Độ quan tâm', 'hot' => 'Đánh dấu nổi bật', 'hr' => 'Lý do nổi bật', 'od' => 'Cờ tỷ lệ trước trận, có thể bằng 0 dù đã có tệp tỷ lệ', 'md' => 'Có dữ liệu chi tiết');
    $feed = S191_Feed::get('football/hot.json');
    $row = (array) ($feed['data']['matches'][0] ?? array());
    $rows = array();
    foreach ((array) ($feed['data']['schema']['matches'] ?? array()) as $i => $field) {
        $v = $row[$i] ?? '';
        $rows[] = array('<code>' . esc_html((string) $field) . '</code>', (string) $i, esc_html($words[$field] ?? 'Chưa có mô tả'), '<code>' . esc_html(is_array($v) ? (string) wp_json_encode($v, JSON_UNESCAPED_UNICODE) : (string) $v) . '</code>');
    }
    return array('html' => $rows ? s191_table(array('Trường', 'Vị trí', 'Ý nghĩa', 'Ví dụ thật'), $rows, 's191-fields') : s191_none($feed, 'Nguồn chưa trả cấu trúc dòng trận.'), 'ttl' => 600);
}

function s191_view_api_status(array $args, string $tail): ?array
{
    if ($tail !== '') {
        return null;
    }
    $rows = array();
    $paths = array_filter(array_map('s191_api_fill', array_keys(s191_api_routes())), fn ($p) => !str_contains($p, '//') && !str_contains($p, '/.json'));
    S191_Feed::many($paths);
    foreach ($paths as $path) {
        $f = S191_Feed::get($path);
        $rows[] = array('<code>' . esc_html($path) . '</code>', '<span class="s191-health s191-health-' . $f['state'] . '">' . array('ok' => 'Đọc được', 'stale' => 'Dùng bản lưu', 'missing' => 'Không có dữ liệu', 'error' => 'Lỗi kết nối')[$f['state']] . '</span>', $f['at'] ? s191_time('H:i:s d/m', $f['at']) : '–');
    }
    return array('html' => s191_table(array('Đường dẫn', 'Tình trạng', 'Bản lưu lúc'), $rows), 'index' => false, 'ttl' => 120);
}
