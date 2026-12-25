<?php
defined('ABSPATH') || exit;

function svpu_part_seo_box(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$route = $ctx['route'] ?? '';
$h1 = svpu_h1();
$day = $ctx['day'] ?? svpu_day();
$dmy = svpu_dm($day, 'd/m/Y');
$text = [];
$links = [];

switch ($route) {
    case 'home':
        $text[] = 'Trang tổng hợp tỷ số bóng đá trực tiếp, lịch thi đấu, kết quả và tỷ lệ kèo hôm nay. Dữ liệu được cập nhật tự động theo từng phút cho hàng nghìn giải đấu, từ Ngoại hạng Anh, La Liga, Serie A, Bundesliga, Ligue 1 đến V-League.';
        $text[] = 'Bấm vào từng trận để xem diễn biến, thống kê, đội hình, lịch sử đối đầu và so sánh tỷ lệ kèo của nhiều nguồn giá.';
        $links = [['Lịch thi đấu', svpu_url('fixtures')], ['Kết quả', svpu_url('results')], ['Tỷ lệ kèo', svpu_url('odds')], ['Bảng xếp hạng', svpu_url('standings')]];
        break;
    case 'live':
        $text[] = 'Tỷ số trực tiếp các trận đang diễn ra: phút thi đấu, tỷ số hiệp 1, thẻ đỏ và trạng thái trận được làm mới liên tục mà không cần tải lại trang.';
        $text[] = 'Khi chưa có trận nào đang đá, trang hiển thị các trận tâm điểm trong ngày để bạn theo dõi trước giờ bóng lăn.';
        $links = [['Kèo trực tiếp', svpu_url('odds-live')], ['Lịch thi đấu hôm nay', svpu_url('fixtures')]];
        break;
    case 'fixtures':
    case 'results':
        $n = count($ctx['feed']['matches'] ?? []);
        $what = $route === 'results' ? 'kết quả' : 'lịch thi đấu';
        $text[] = sprintf('%s bóng đá ngày %s gồm %s trận thuộc %s giải đấu, sắp xếp theo giải và giờ bóng lăn (giờ Việt Nam).',
            ucfirst($what), $dmy, number_format($n, 0, ',', '.'), number_format(count($ctx['groups'] ?? []), 0, ',', '.'));
        $text[] = $route === 'results'
            ? 'Mỗi trận có tỷ số hiệp 1, cả trận và liên kết tới trang chi tiết với thống kê, diễn biến và đội hình.'
            : 'Dùng thanh ngày để chuyển nhanh giữa các ngày trong tuần; ngày chưa có dữ liệu sẽ bị làm mờ.';
        $links = [[$route === 'results' ? 'Lịch thi đấu' : 'Kết quả', svpu_url($route === 'results' ? 'fixtures' : 'results', $day === svpu_day() ? '' : $day)], ['Tỷ lệ kèo ' . svpu_dm($day, 'd/m'), svpu_url('odds', $day === svpu_day() ? '' : $day)], ['Bảng xếp hạng', svpu_url('standings')]];
        break;
    case 'odds':
    case 'odds-live':
        $text[] = $route === 'odds'
            ? "Tỷ lệ kèo bóng đá ngày $dmy: kèo châu Á (HDP), tài xỉu (T/X), 1X2, chẵn/lẻ (L/C), hai đội ghi bàn (GG/NG) cho cả trận và hiệp 1."
            : 'Tỷ lệ kèo trực tiếp các trận đang đá, biến động theo từng phút thi đấu.';
        $text[] = 'Giá màu xanh ▲ là tăng, màu đỏ ▼ là giảm so với giá mở cửa. Có thể chọn từng nguồn để so sánh vì mỗi nguồn ra giá khác nhau.';
        $links = [['Kèo trực tiếp', svpu_url('odds-live')], ['Lịch thi đấu', svpu_url('fixtures')], ['Kết quả', svpu_url('results')]];
        break;
    case 'standings-index':
    case 'standings':
    case 'leagues':
        $name = isset($ctx['league']) ? svpu_league_name($ctx['league']) : '';
        $season = $name ? SVPU_API::season((int) $ctx['league']['id'], (int) $ctx['season']) : '';
        $text[] = $name
            ? "Bảng xếp hạng $name mùa $season: điểm, số trận, hiệu số bàn thắng và phong độ 5 trận gần nhất của từng đội, cập nhật ngay sau khi trận đấu kết thúc."
            : 'Danh sách giải đấu theo quốc gia kèm bảng xếp hạng, lịch thi đấu, kết quả và vua phá lưới của từng mùa giải.';
        $text[] = 'Chọn giải ở cột bên trái hoặc tìm theo tên để xem nhanh; các mục chưa có dữ liệu sẽ bị làm mờ.';
        $links = [['Tất cả giải đấu', svpu_url('leagues')], ['Bảng xếp hạng', svpu_url('standings')], ['Kết quả', svpu_url('results')]];
        break;
    case 'league':
        $name = svpu_league_name($ctx['league']);
        $text[] = sprintf('%s mùa %s: lịch thi đấu và kết quả theo từng vòng, bảng xếp hạng, vua phá lưới, kiến tạo và thông tin các đội tham dự.', $name, SVPU_API::season((int) $ctx['league']['id'], (int) $ctx['season']));
        $text[] = 'Chọn mùa giải ở đầu trang để xem lại dữ liệu các mùa trước.';
        $links = [['BXH ' . $name, svpu_url_league($ctx['league'], 'standings')], ['Tất cả giải đấu', svpu_url('leagues')]];
        break;
    case 'match':
        $m = $ctx['match'];
        $text[] = sprintf('%s gặp %s lúc %s. Trang trận đấu tổng hợp diễn biến, thống kê, đội hình ra sân, lịch sử đối đầu, phong độ và tỷ lệ kèo từ nhiều nguồn giá.',
            $m['home']['name'], $m['away']['name'], svpu_time($m['ts'], 'H:i d/m/Y'));
        $links = [['Lịch thi đấu ' . svpu_time($m['ts'], 'd/m'), svpu_url('fixtures', svpu_time($m['ts'], 'Y-m-d'))], ['Tỷ lệ kèo', svpu_url('odds', svpu_time($m['ts'], 'Y-m-d'))]];
        break;
    case 'streams':
    case 'stream':
        $text[] = 'Trực tiếp bóng đá hôm nay: lịch phát sóng có bình luận tiếng Việt và tỷ số trực tiếp của tất cả các trận đang diễn ra, cập nhật từng phút.';
        $text[] = 'Mỗi trận có thể có nhiều luồng; nếu một luồng không mở được, trình phát tự chuyển sang luồng khác, hết luồng thì quay lại danh sách trực tiếp.';
        $links = [['Kèo trực tiếp', svpu_url('odds-live')], ['Lịch thi đấu', svpu_url('fixtures')], ['Kết quả', svpu_url('results')]];
        break;
    case 'video':
        $text[] = 'Video highlights, bàn thắng và khoảnh khắc đáng chú ý mới nhất, sắp xếp theo thời gian đăng. Mỗi chuyên mục chỉ hiển thị các video mới.';
        $links = [['Kết quả bóng đá', svpu_url('results')], ['Trực tiếp bóng đá', svpu_url('streams')]];
        break;
}

$auto = [
    'match' => 'auto-match', 'standings' => 'auto-standings', 'league' => 'auto-league',
    'fixtures' => 'auto-day', 'results' => 'auto-day', 'odds' => 'auto-day',
][$route] ?? '';
$auto_html = '';
if ($auto) {
    ob_start();
    svpu_part($auto, ['ctx' => $ctx]);
    $auto_html = trim((string) ob_get_clean());
}

$page_html = (string) ($ctx['page_html'] ?? '');
if ($page_html) {
    $text = [];
    $links = [];
}

if (!$text && !$auto_html && !$page_html) {
    return;
}
?>
<section id="m7-gioi-thieu" class="m7-wrap m7-seobox<?php echo $auto_html ? ' m7-is-auto m7-is-' . esc_attr($route) : ''; ?>" aria-label="Giới thiệu">
    <div class="m7-card">
        <h2><?php echo esc_html($h1); ?></h2>
        <?php if ($auto_html) :
            echo $auto_html;
        else :
            foreach ($text as $p) : ?>
                <p><?php echo esc_html($p); ?></p>
            <?php endforeach;
        endif; ?>
        <?php if ($page_html) : ?>
            <div class="m7-seobox-page"><?php echo $page_html; ?></div>
        <?php endif; ?>
        <?php if ($links) : ?>
            <p class="m7-seobox-links">
                <?php foreach ($links as [$label, $url]) : ?>
                    <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
                <?php endforeach; ?>
            </p>
        <?php endif; ?>
    </div>
</section>
<?php
}

function svpu_part_auto_day(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$route = $ctx['route'];
$day = $ctx['day'];
$dmy = svpu_dm($day, 'd/m/Y');
$groups = $ctx['groups'];
if (!$groups) {
    return;
}
$all = array_merge(...array_map(static fn ($g) => $g['matches'], $groups));
$count = count($all);
$text = [];
$table = null;

if ($route === 'fixtures') {
    usort($groups, static fn ($a, $b) => count($b['matches']) <=> count($a['matches']));
    $slots = ['Sáng (trước 12h)' => 0, 'Chiều (12h–18h)' => 0, 'Tối (18h–24h)' => 0];
    foreach ($all as $m) {
        $h = (int) svpu_time($m['ts'], 'G');
        $slots[$h < 12 ? 'Sáng (trước 12h)' : ($h < 18 ? 'Chiều (12h–18h)' : 'Tối (18h–24h)')]++;
    }
    arsort($slots);
    $text[] = sprintf('Ngày %s có %s trận đấu thuộc %d giải; khung giờ dày đặc nhất là %s với %d trận.',
        $dmy, number_format($count, 0, ',', '.'), count($groups), mb_strtolower((string) array_key_first($slots)), reset($slots));
    $table = ['Giải nhiều trận nhất', ['Giải đấu', 'Số trận', 'Trận đầu tiên'], array_map(static fn ($g) => [
        svpu_league_name($g['league']), (string) count($g['matches']), svpu_time($g['matches'][0]['ts'], 'H:i'),
    ], array_slice($groups, 0, 6))];
} elseif ($route === 'results') {
    $done = array_values(array_filter($all, static fn ($m) => $m['state'] === 'done' && $m['has_score']));
    if (!$done) {
        return;
    }
    $goals = $hw = $dr = 0;
    foreach ($done as $m) {
        $goals += (int) $m['gh'] + (int) $m['ga'];
        $c = (int) $m['gh'] <=> (int) $m['ga'];
        $hw += $c > 0 ? 1 : 0;
        $dr += $c === 0 ? 1 : 0;
    }
    $n = count($done);
    $text[] = sprintf('Ngày %s khép lại %d trận với %s bàn thắng (%s bàn/trận). Đội chủ nhà thắng %d%%, hòa %d%%, đội khách thắng %d%%.',
        $dmy, $n, number_format($goals, 0, ',', '.'), number_format($goals / $n, 2, ',', ''), round($hw * 100 / $n), round($dr * 100 / $n), 100 - round($hw * 100 / $n) - round($dr * 100 / $n));
    usort($done, static fn ($a, $b) => ((int) $b['gh'] + (int) $b['ga']) <=> ((int) $a['gh'] + (int) $a['ga']));
    $table = ['Trận nhiều bàn thắng nhất', ['Trận đấu', 'Tỷ số', 'Hiệp 1'], array_map(static fn ($m) => [
        $m['home']['name'] . ' – ' . $m['away']['name'], $m['gh'] . '-' . $m['ga'], is_numeric($m['hth']) ? $m['hth'] . '-' . $m['hta'] : '–',
    ], array_slice($done, 0, 6))];
} elseif ($route === 'odds') {
    $fav = [];
    $ou = [];
    foreach ($all as $m) {
        $mw = $m['odds']['mw'] ?? [];
        $p = array_filter([(float) ($mw['home'] ?? 0), (float) ($mw['away'] ?? 0)]);
        if ($p) {
            $side = (float) ($mw['home'] ?? 99) <= (float) ($mw['away'] ?? 99) ? 'home' : 'away';
            $fav[] = [$m, $side, min($p)];
        }
        if ((float) ($m['odds']['ou']['over'] ?? 0) > 1) {
            $ou[] = $m;
        }
    }
    usort($fav, static fn ($a, $b) => $a[2] <=> $b[2]);
    usort($ou, static fn ($a, $b) => (float) $a['odds']['ou']['over'] <=> (float) $b['odds']['ou']['over']);
    $text[] = sprintf('Bảng kèo ngày %s gồm %s trận%s.', $dmy, number_format($count, 0, ',', '.'),
        $ctx['bookmaker'] ? ' của ' . $ctx['bookmaker']['name'] : ' tổng hợp từ ' . count($ctx['bookmakers']) . ' nguồn giá');
    if ($fav) {
        [$m, $side, $p] = $fav[0];
        $text[] = sprintf('Cửa trên được đánh giá cao nhất là %s (1X2: %s) trong trận %s – %s.', $m[$side]['name'], svpu_num($p), $m['home']['name'], $m['away']['name']);
    }
    if ($ou) {
        $text[] = sprintf('Trận được dự báo nhiều bàn nhất là %s – %s (Tài %s: %s).', $ou[0]['home']['name'], $ou[0]['away']['name'], svpu_line($ou[0]['odds']['ou']['line']), svpu_num($ou[0]['odds']['ou']['over']));
    }
    $table = ['Cửa trên sáng giá nhất', ['Đội', 'Đối thủ', '1X2'], array_map(static fn ($f) => [
        $f[0][$f[1]]['name'], $f[0][$f[1] === 'home' ? 'away' : 'home']['name'], svpu_num($f[2]),
    ], array_slice($fav, 0, 6))];
}
?>
<div class="m7-auto-lead">
    <p><?php echo esc_html(implode(' ', $text)); ?></p>
</div>
<?php if ($table && $table[2]) :
    [$caption, $head, $rows] = $table; ?>
    <table class="m7-dtable m7-dtable-wide">
        <caption><?php echo esc_html($caption); ?></caption>
        <thead><tr><?php foreach ($head as $h) : ?><th><?php echo esc_html($h); ?></th><?php endforeach; ?></tr></thead>
        <tbody>
            <?php foreach ($rows as $r) : ?>
                <tr><th scope="row"><?php echo esc_html($r[0]); ?></th><?php foreach (array_slice($r, 1) as $c) : ?><td><?php echo esc_html($c); ?></td><?php endforeach; ?></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php
}

function svpu_part_auto_match(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$m = $ctx['match'];
$d = $ctx['detail'];
$lg = $ctx['league'];
$home = $m['home']['name'];
$away = $m['away']['name'];
$when = svpu_time($m['ts'], 'H:i') . ' ngày ' . svpu_time($m['ts'], 'd/m/Y');
$league = svpu_league_name($lg + ['id' => $m['lg']]);
$seed = $m['id'];

if ($m['state'] === 'done' && $m['has_score']) {
    $res = (int) $m['gh'] <=> (int) $m['ga'];
    $lead = svpu_pick([
        "Trận $home gặp $away thuộc $league đã khép lại với tỷ số {$m['gh']}-{$m['ga']}",
        "$home và $away chia tay nhau với kết quả {$m['gh']}-{$m['ga']} trong khuôn khổ $league",
        "Chung cuộc $home {$m['gh']}-{$m['ga']} $away ở $league",
    ], $seed);
    $lead .= is_numeric($m['hth']) ? " (hiệp 1: {$m['hth']}-{$m['hta']})." : '.';
    $lead .= ' ' . ($res === 0 ? 'Hai đội chia điểm sau 90 phút.' : ($res > 0 ? "$home giành trọn 3 điểm trên sân nhà." : "$away mang về chiến thắng trên sân khách."));
} elseif ($m['state'] === 'live') {
    $lead = "$home và $away đang thi đấu, tỷ số hiện tại {$m['gh']}-{$m['ga']} ({$m['label']}).";
} else {
    $lead = svpu_pick([
        "$home tiếp đón $away lúc $when trong khuôn khổ $league.",
        "Lúc $when, $home sẽ chạm trán $away ở $league.",
        "Trận $home vs $away ($league) diễn ra vào $when.",
    ], $seed);
}

$pos = [];
foreach ($d['standings'] as $g) {
    foreach ($g['rows'] as $r) {
        foreach (['home', 'away'] as $side) {
            if ((int) $r['tid'] === (int) $m[$side]['id']) {
                $pos[$side] = $r;
            }
        }
    }
}
$sentences = [];
if (isset($pos['home'], $pos['away'])) {
    $gap = (int) $pos['home']['pts'] - (int) $pos['away']['pts'];
    $sentences[] = sprintf('Trên bảng xếp hạng, %s xếp thứ %d (%d điểm), %s xếp thứ %d (%d điểm)%s.',
        $home, $pos['home']['rk'], $pos['home']['pts'], $away, $pos['away']['rk'], $pos['away']['pts'],
        $gap ? ', cách nhau ' . abs($gap) . ' điểm' : ', bằng điểm nhau');
}
$fh = $d['context']['home']['form'] ?? '';
$fa = $d['context']['away']['form'] ?? '';
if ($fh && $fa) {
    $pts = static fn ($f) => substr_count($f, 'W') * 3 + substr_count($f, 'D');
    $sentences[] = sprintf('Phong độ 5 trận gần nhất: %s %s (%d điểm), %s %s (%d điểm).', $home, svpu_form_vi($fh), $pts($fh), $away, svpu_form_vi($fa), $pts($fa));
}
$h2h = array_slice($d['h2h'], 0, 10);
if ($h2h) {
    $w = ['home' => 0, 'draw' => 0, 'away' => 0];
    $goals = 0;
    foreach ($h2h as $x) {
        $goals += (int) $x['gh'] + (int) $x['ga'];
        $diff = (int) $x['gh'] <=> (int) $x['ga'];
        if (!$diff) {
            $w['draw']++;
        } else {
            $winner = $diff > 0 ? $x['home']['id'] : $x['away']['id'];
            $w[(int) $winner === (int) $m['home']['id'] ? 'home' : 'away']++;
        }
    }
    $sentences[] = sprintf('Trong %d lần đối đầu gần nhất, %s thắng %d, hòa %d, %s thắng %d; trung bình %s bàn/trận.',
        count($h2h), $home, $w['home'], $w['draw'], $away, $w['away'], number_format($goals / count($h2h), 1, ',', ''));
}
if (!empty($d['prediction']['advice'])) {
    $p = $d['prediction']['percent'];
    $sentences[] = sprintf('Dự đoán xác suất: %s thắng %s, hòa %s, %s thắng %s.', $home, $p[0] ?? '–', $p[1] ?? '–', $away, $p[2] ?? '–');
}

$info = array_filter([
    'Giải đấu' => $league . ($m['round'] ? ' · ' . svpu_round_label($m['round']) : ''),
    'Thời gian' => $when,
    'Sân vận động' => trim($m['venue'] . ($m['city'] ? ', ' . $m['city'] : ''), ', '),
    'Trọng tài' => $m['referee'],
    'Kết quả' => $m['has_score'] ? $m['gh'] . ' - ' . $m['ga'] . (is_numeric($m['hth']) ? ' (HT ' . $m['hth'] . '-' . $m['hta'] . ')' : '') : '',
]);
$o = $d['odds'];
$odds_rows = [];
if ($o) {
    $now = $o['now'];
    $open = $o['open'] ?? [];
    $fmt = static fn ($mk, array $keys, array $was = []) => implode(' / ', array_map(static fn ($k) => svpu_odd(svpu_num($mk[$k] ?? '') ?: '–', $was[$k] ?? null), $keys));
    $same = static fn (string $mk) => ($now[$mk]['line'] ?? '') == ($open[$mk]['line'] ?? '') ? $open[$mk] ?? [] : [];
    if (!empty($now['ah'])) {
        $odds_rows[] = ['Châu Á (HDP)', esc_html(svpu_line($open['ah']['line'] ?? '', true)) . ' · ' . $fmt($open['ah'] ?? [], ['home', 'away']), esc_html(svpu_line($now['ah']['line'] ?? '', true)) . ' · ' . $fmt($now['ah'], ['home', 'away'], $same('ah'))];
    }
    if (!empty($now['ou'])) {
        $odds_rows[] = ['Tài xỉu', esc_html(svpu_line($open['ou']['line'] ?? '', false)) . ' · ' . $fmt($open['ou'] ?? [], ['over', 'under']), esc_html(svpu_line($now['ou']['line'] ?? '', false)) . ' · ' . $fmt($now['ou'], ['over', 'under'], $same('ou'))];
    }
    if (!empty($now['mw'])) {
        $odds_rows[] = ['1X2', $fmt($open['mw'] ?? [], ['home', 'draw', 'away']), $fmt($now['mw'], ['home', 'draw', 'away'], $open['mw'] ?? [])];
    }
}
?>
<div class="m7-auto-lead">
    <p><?php echo esc_html($lead . ' ' . implode(' ', $sentences)); ?></p>
</div>
<div class="m7-auto-grid">
    <table class="m7-kv">
        <caption>Thông tin trận đấu</caption>
        <tbody>
            <?php foreach ($info as $k => $v) : ?>
                <tr><th scope="row"><?php echo esc_html($k); ?></th><td><?php echo esc_html($v); ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php if ($odds_rows) : ?>
        <table class="m7-dtable">
            <caption>Tỷ lệ kèo tham khảo<?php echo $o['bookmaker'] ? ' · ' . esc_html($o['bookmaker']) : ''; ?></caption>
            <thead><tr><th>Kèo</th><th>Mở cửa</th><th>Hiện tại</th></tr></thead>
            <tbody>
                <?php foreach ($odds_rows as [$k, $a, $b]) : ?>
                    <tr><th scope="row"><?php echo esc_html($k); ?></th><td><?php echo $a; ?></td><td><b><?php echo $b; ?></b></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif (isset($pos['home'], $pos['away'])) : ?>
        <table class="m7-dtable">
            <caption>So sánh trên bảng xếp hạng</caption>
            <thead><tr><th></th><th><?php echo esc_html($home); ?></th><th><?php echo esc_html($away); ?></th></tr></thead>
            <tbody>
                <?php foreach (['rk' => 'Hạng', 'pl' => 'Số trận', 'pts' => 'Điểm', 'gf' => 'Bàn thắng', 'ga' => 'Bàn thua'] as $k => $label) : ?>
                    <tr><th scope="row"><?php echo esc_html($label); ?></th><td><?php echo (int) $pos['home'][$k]; ?></td><td><?php echo (int) $pos['away'][$k]; ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php
}

function svpu_part_auto_standings(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$groups = $ctx['groups'];
$rows = array_merge(...array_map(static fn ($g) => $g['rows'], $groups ?: [['rows' => []]]));
$rows = array_values(array_filter($rows, static fn ($r) => (int) $r['pl'] > 0));
if (!$rows) {
    return;
}
$name = svpu_league_name($ctx['league']);
$season = SVPU_API::season((int) $ctx['league']['id'], (int) $ctx['season']);
$seed = $ctx['league']['id'] . '-' . $ctx['season'];
$played = intdiv(array_sum(array_column($rows, 'pl')), 2);
$goals = array_sum(array_column($rows, 'gf'));
$form_pts = static fn ($r) => substr_count((string) $r['form'], 'W') * 3 + substr_count((string) $r['form'], 'D');

$top = static function (callable $v, bool $min = false) use ($rows): array {
    $best = $rows[0];
    foreach ($rows as $r) {
        if ($min ? $v($r) < $v($best) : $v($r) > $v($best)) {
            $best = $r;
        }
    }
    return [$best, $v($best)];
};

$text = [];
if (count($groups) === 1) {
    $t = $groups[0]['rows'];
    $l1 = $t[0];
    $l2 = $t[1] ?? null;
    $last = end($t);
    $rounds = max(array_column($t, 'pl'));
    $text[] = svpu_pick([
        "Sau %d vòng đấu của %s mùa %s, %s đang dẫn đầu với %d điểm",
        "%d vòng đã qua ở %s mùa %s và %s tạm đứng đầu bảng với %d điểm",
        "Qua %d lượt trận %s mùa %s, ngôi đầu thuộc về %s (%d điểm)",
    ], $seed);
    $text[0] = sprintf($text[0], $rounds, $name, $season, $l1['team']['name'], $l1['pts'])
        . ($l2 ? sprintf(', hơn %s %d điểm.', $l2['team']['name'], (int) $l1['pts'] - (int) $l2['pts']) : '.');
    $text[] = sprintf('%s hiện đứng cuối bảng với %d điểm sau %d trận.', $last['team']['name'], $last['pts'], $last['pl']);
} else {
    $text[] = sprintf('%s mùa %s chia thành %d bảng đấu; bảng dưới đây tổng hợp đội dẫn đầu từng bảng.', $name, $season, count($groups));
}
$text[] = sprintf('Toàn giải đã có %s bàn thắng sau %s trận, trung bình %s bàn/trận.',
    number_format($goals, 0, ',', '.'), number_format($played, 0, ',', '.'), $played ? number_format($goals / $played, 2, ',', '') : '0');

[$atk, $atk_v] = $top(static fn ($r) => (int) $r['gf']);
[$def, $def_v] = $top(static fn ($r) => (int) $r['ga'], true);
[$win, $win_v] = $top(static fn ($r) => (int) $r['w']);
[$drw, $drw_v] = $top(static fn ($r) => (int) $r['d']);
[$frm, $frm_v] = $top($form_pts);
[$gd, $gd_v] = $top(static fn ($r) => (int) $r['gd']);
$records = [
    ['Hàng công tốt nhất', $atk, $atk_v . ' bàn'],
    ['Hàng thủ tốt nhất', $def, $def_v . ' bàn thua'],
    ['Hiệu số cao nhất', $gd, ($gd_v > 0 ? '+' : '') . $gd_v],
    ['Thắng nhiều nhất', $win, $win_v . ' trận'],
    ['Hòa nhiều nhất', $drw, $drw_v . ' trận'],
    ['Phong độ tốt nhất (5 trận)', $frm, svpu_form_vi((string) $frm['form']) . ' · ' . $frm_v . ' điểm'],
];
?>
<div class="m7-auto-lead">
    <p><?php echo esc_html(implode(' ', $text)); ?></p>
</div>
<div class="m7-auto-grid">
    <table class="m7-dtable m7-dtable-rec">
        <caption>Chỉ số nổi bật mùa <?php echo esc_html($season); ?></caption>
        <thead><tr><th>Chỉ số</th><th>Đội</th><th>Thành tích</th></tr></thead>
        <tbody>
            <?php foreach ($records as [$label, $r, $value]) : ?>
                <tr><th scope="row"><?php echo esc_html($label); ?></th><td><span class="m7-dtable-team"><?php echo svpu_team_logo($r['team'], 18); ?><?php echo esc_html($r['team']['name']); ?></span></td><td><b><?php echo esc_html($value); ?></b></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php if (count($groups) > 1) : ?>
        <table class="m7-dtable">
            <caption>Dẫn đầu từng bảng</caption>
            <thead><tr><th>Bảng</th><th>Đội</th><th>Điểm</th></tr></thead>
            <tbody>
                <?php foreach ($groups as $g) :
                    $r = $g['rows'][0]; ?>
                    <tr><th scope="row"><?php echo esc_html(str_replace('Group', 'Bảng', $g['name'])); ?></th><td><span class="m7-dtable-team"><?php echo svpu_team_logo($r['team'], 18); ?><?php echo esc_html($r['team']['name']); ?></span></td><td><b><?php echo (int) $r['pts']; ?></b></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else :
        $t = $groups[0]['rows'];
        $pick = array_merge(array_slice($t, 0, 4), count($t) > 7 ? array_slice($t, -3) : []); ?>
        <table class="m7-dtable">
            <caption><?php echo esc_html((svpu_league_catalog()[$ctx['league']['id']]['type'] ?? '') === 'Cup' ? 'Nhóm dẫn đầu & nhóm cuối bảng' : 'Cuộc đua vô địch & trụ hạng'); ?></caption>
            <thead><tr><th>#</th><th>Đội</th><th>Điểm</th><th>Cách đầu bảng</th></tr></thead>
            <tbody>
                <?php foreach ($pick as $i => $r) : ?>
                    <?php if ($i === 4) : ?><tr class="m7-is-gap"><td colspan="4">…</td></tr><?php endif; ?>
                    <tr><th scope="row"><?php echo (int) $r['rk']; ?></th><td><span class="m7-dtable-team"><?php echo svpu_team_logo($r['team'], 18); ?><?php echo esc_html($r['team']['name']); ?></span></td><td><b><?php echo (int) $r['pts']; ?></b></td><td><?php echo $r === $t[0] ? '—' : '-' . ((int) $t[0]['pts'] - (int) $r['pts']); ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php
}

function svpu_part_auto_league(array $__vars = []): void {
extract($__vars, EXTR_SKIP);

$lg = $ctx['league'];
$st = $ctx['stats'];
$name = svpu_league_name($lg);
$season = SVPU_API::season((int) $ctx['league']['id'], (int) $ctx['season']);
$seed = $lg['id'] . '-' . $ctx['season'];
$leader = $ctx['standings'][0]['rows'][0] ?? null;
$scorer = $ctx['scorers'][0] ?? null;
$clubs = $ctx['clubs'];
$oldest = $clubs ? array_reduce($clubs, static fn ($a, $c) => $c['founded'] && (!$a || $c['founded'] < $a['founded']) ? $c : $a) : null;
$biggest = $clubs ? array_reduce($clubs, static fn ($a, $c) => !empty($c['venue']['capacity']) && (!$a || $c['venue']['capacity'] > $a['venue']['capacity']) ? $c : $a) : null;
$cap = $clubs ? array_sum(array_map(static fn ($c) => (int) ($c['venue']['capacity'] ?? 0), $clubs)) : 0;
$rec = $ctx['records'];
$score = static fn ($m) => $m ? sprintf('%s %d-%d %s (%s)', $m['home']['name'], $m['gh'], $m['ga'], $m['away']['name'], svpu_time($m['ts'], 'd/m')) : '';

$text = [svpu_pick([
    "%s mùa %s quy tụ %d đội, đã diễn ra %d/%d trận.",
    "Mùa %2\$s của %1\$s có %3\$d đội tham dự; %4\$d trên tổng số %5\$d trận đã thi đấu.",
    "%d/%d trận của %s mùa %s đã khép lại với sự góp mặt của %d đội.",
], $seed)];
$text[0] = str_starts_with($text[0], '%d/%d')
    ? sprintf($text[0], $st['played'], $st['total'], $name, $season, $st['teams'])
    : sprintf($text[0], $name, $season, $st['teams'], $st['played'], $st['total']);
if ($st['played']) {
    $text[] = sprintf('Tổng cộng %s bàn thắng được ghi, trung bình %s bàn mỗi trận.', number_format($st['goals'], 0, ',', '.'), number_format($st['goals'] / $st['played'], 2, ',', ''));
}
if ($leader) {
    $text[] = sprintf('%s đang dẫn đầu bảng xếp hạng với %d điểm sau %d trận.', $leader['team']['name'], $leader['pts'], $leader['pl']);
}
if ($scorer) {
    $text[] = sprintf('%s (%s) dẫn đầu danh sách ghi bàn với %d bàn sau %d trận.', $scorer['name'], $scorer['team_name'], $scorer['goals'], $scorer['apps']);
}

$profile = array_filter([
    'Quốc gia' => svpu_country_name($lg),
    'Thời gian' => !empty($lg['start']) ? svpu_dm($lg['start'], 'd/m/Y') . ' – ' . svpu_dm($lg['end'], 'd/m/Y') : '',
    'Số đội' => $st['teams'] ? (string) $st['teams'] : '',
    'Số vòng' => !empty($lg['total_rounds']) ? (string) $lg['total_rounds'] : (string) count($ctx['rounds']),
    'Trận đã đá' => $st['played'] . ' / ' . $st['total'],
    'Bàn thắng' => $st['played'] ? $st['goals'] . ' (' . number_format($st['goals'] / $st['played'], 2, ',', '') . '/trận)' : '',
    'Chủ / Hòa / Khách' => $st['sample'] ? implode(' / ', array_map(static fn ($k) => round($st['results'][$k] * 100 / $st['sample']) . '%', ['home', 'draw', 'away'])) : '',
    'Tổng sức chứa các sân' => $cap ? number_format($cap, 0, ',', '.') . ' chỗ' : '',
]);
$facts = array_filter([
    ['Đội dẫn đầu', $leader ? $leader['team']['name'] . ' · ' . $leader['pts'] . ' điểm' : ''],
    ['Vua phá lưới', $scorer ? $scorer['name'] . ' · ' . $scorer['goals'] . ' bàn, ' . (int) $scorer['apps'] . ' trận' : ''],
    ['Trận nhiều bàn nhất', $score($rec['goals'])],
    ['Thắng đậm nhất', $score($rec['margin'])],
    ['Sân lớn nhất', $biggest ? $biggest['venue']['name'] . ' (' . $biggest['name'] . ') · ' . number_format($biggest['venue']['capacity'], 0, ',', '.') . ' chỗ' : ''],
    ['CLB lâu đời nhất', $oldest ? $oldest['name'] . ' · thành lập ' . $oldest['founded'] : ''],
], static fn ($f) => $f[1] !== '');
?>
<div class="m7-auto-lead">
    <p><?php echo esc_html(implode(' ', $text)); ?></p>
</div>
<dl class="m7-profile">
    <?php foreach ($profile as $k => $v) : ?>
        <div><dt><?php echo esc_html($k); ?></dt><dd><?php echo esc_html($v); ?></dd></div>
    <?php endforeach; ?>
</dl>
<?php if ($facts) : ?>
    <table class="m7-kv m7-kv-wide">
        <caption>Những con số đáng chú ý</caption>
        <tbody>
            <?php foreach ($facts as [$k, $v]) : ?>
                <tr><th scope="row"><?php echo esc_html($k); ?></th><td><?php echo esc_html($v); ?></td></tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php
}
