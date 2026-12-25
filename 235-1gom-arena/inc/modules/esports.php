<?php
defined('ABSPATH') || exit;

add_action('init', fn () => add_rewrite_rule('^' . GOAR_PATHS['esports'] . '/?$', 'index.php?goar_view=esports', 'top'));

function goar_esports_day(string $day): ?array
{
    $key = 'es_daily_v3_' . $day;
    // Local Center already caches the verified daily response across profiles.
    $shared = defined('TC') && is_multisite();
    $cached = $shared ? false : get_transient($key);
    if (is_array($cached)) return $cached['events'] ?? null;
    $r = wp_safe_remote_get('https://api.383.im/esports/' . $day . '.json', ['timeout'=>7, 'redirection'=>0, 'limit_response_size'=>12582912]);
    $d = wp_remote_retrieve_response_code($r) === 200 ? json_decode(wp_remote_retrieve_body($r), true) : null;
    if (($d['meta']['sport'] ?? '') !== 'esports' || (string)($d['meta']['date_key'] ?? '') !== $day
        || !is_array($d['matches'] ?? null) || !is_array($d['schema']['matches'] ?? null)
        || array_slice($d['schema']['matches'],0,16) !== ['id','sec','ts','dt','status','name','slug','vg','vt','lg','sr','tr','type','bo','op','rs']
        || array_slice($d['schema']['actors'] ?? [],0,3) !== ['id','type','name']) {
        if (!$shared) set_transient($key, ['error'=>true], 25);
        return null;
    }
    $allow = ['dota-2','cs-go','league-of-legends','valorant','mlbb','kog','ow','starcraft-2','r6-siege','cod-mw','rl','fifa'];
    $out = [];
    foreach ($d['matches'] as $id=>$row) {
        if (!is_array($row) || count($row)<16 || (int)$id!==(int)$row[0] || empty($row[2]) || !is_array($row[14]) || count($row[14])!==2) continue;
        $g = $d['videogames'][$row[7]] ?? [];
        $l = $d['leagues'][$row[9]] ?? [];
        if (!in_array($g[2] ?? '', $allow, true) || empty($g[1]) || empty($l[1]) || $g[0]!=$row[7] || $l[0]!=$row[9]) continue;
        $teams = [];
        foreach ($row[14] as $ref) {
            $a = is_string($ref) ? ($d['actors'][$ref] ?? []) : [];
            if (empty($a[2]) || !in_array($a[1] ?? '', ['Team','Player'],true)) continue;
            $teams[$a[0]] = $a[2];
        }
        if (count($teams)!==2) continue;
        $bucket = ['running'=>'live','not_started'=>'next','finished'=>'done'][$row[4]] ?? null;
        if (!$bucket || ($bucket==='next' && (int)$row[2]<time())) continue;
        $scores = [];
        if ($bucket!=='next' && is_array($row[15])) foreach ($row[15] as $pair) {
            if (!empty($pair[0]) && is_numeric($pair[1] ?? null)) $scores[$pair[0]]=(int)$pair[1];
        }
        [$a,$b] = array_keys($teams);
        if (!$scores && $bucket !== 'next' && is_array($row[15]) && count($row[15]) === 2) {
            [$first, $second] = array_values($row[15]);
            $won = str_replace(array('T:', 'P:'), '', (string) ($row[16] ?? ''));
            $top = ($first[1] ?? 0) <=> ($second[1] ?? 0);
            if (is_numeric($first[1] ?? null) && is_numeric($second[1] ?? null) && ($won === '' || $top === 0 || $won === (string) ($top > 0 ? $a : $b))) {
                $scores = array($a => (int) $first[1], $b => (int) $second[1]);
            }
        }
        $out[$id] = ['id'=>(int)$id,'ts'=>(int)$row[2],'game'=>$g[1],'league'=>$l[1],'bucket'=>$bucket,
            'home'=>$teams[$a],'away'=>$teams[$b],'score'=>isset($scores[$a],$scores[$b]) ? $scores[$a].' – '.$scores[$b] : 'vs'];
    }
    if (!$shared) set_transient($key, ['events'=>$out], $day===goar_today('Ymd')?45:300);
    return $out;
}

function goar_esports_events(): array
{
    static $result;
    if (isset($result)) return $result;
    $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
    $today = goar_esports_day($now->format('Ymd'));
    $next = goar_esports_day($now->modify('+1 day')->format('Ymd'));
    $result = ['live'=>[], 'next'=>[], 'done'=>[], 'down'=>$today===null && $next===null, 'partial'=>$today===null || $next===null];
    foreach (($today ?? []) + ($next ?? []) as $event) $result[$event['bucket']][]=$event;
    foreach (['live','next','done'] as $key) usort($result[$key],static fn($a,$b)=>$a['ts']<=>$b['ts']);
    $result['done'] = array_reverse($result['done']);
    return $result;
}

function goar_esports_rows(array $events): string
{
    $html = '<ul class="goar-handbook-catalog">';
    foreach ($events as $e) {
        $info = goar_time($e['ts'],'H:i d/m').' · '.$e['game'].' · '.$e['league'];
        $html .= '<li class="goar-es-lineitem" data-es-id="'.(int)$e['id'].'"><small>'.esc_html($info).'</small><strong>'.esc_html($e['home'].'  '.$e['score'].'  '.$e['away']).'</strong></li>';
    }
    return $html.'</ul>';
}

function goar_esports_panel(array $data, int $limit = 16): string
{
    if ($data['down']) return goar_empty('Chưa đọc được nguồn esports.');
    $body = $data['partial'] ? goar_empty('Nguồn chỉ trả dữ liệu một ngày.') : '';
    foreach (['live'=>'Đang đấu','next'=>'Sắp đấu','done'=>'Kết quả hôm nay'] as $k=>$label) {
        if (!$data[$k]) continue;
        $body .= goar_card($label, goar_esports_rows(array_slice($data[$k],0,$limit)));
    }
    return $body ?: goar_empty('Chưa có trận esports đủ thông tin hai bên.');
}

function goar_controller_esports(): array
{
    return ['data'=>goar_esports_events(),'title'=>'Lịch và kết quả esports','desc'=>'Esports theo trò chơi và giải đấu.','canonical'=>goar_url('esports')];
}

function goar_guide_list(array $events): string
{
    $html = $day = '';
    foreach ($events as $e) {
        $d = goar_time($e['ts'], 'Y-m-d');
        if ($d !== $day) {
            $day = $d;
            $html .= '<li class="goar-handbook-daybox">' . esc_html(goar_date_label($d)) . '</li>';
        }
        $html .= goar_guide_row($e);
    }
    return '<ol class="goar-handbook-catalog">' . $html . '</ol>';
}

function goar_live_grid(array $events): string
{
    return '<div class="goar-nowplaying-mesh">' . implode('', array_map('goar_stream_card', $events)) . '</div>';
}

function goar_esports_card(int $live = 3, int $next = 6): string
{
    return goar_card('Esports', goar_esports_panel(goar_esports_events(), max(1,$live,$next)), goar_url('esports'));
}
