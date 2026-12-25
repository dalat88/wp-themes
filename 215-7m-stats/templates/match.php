<?php
defined('ABSPATH') || exit;

function svst_view_match(): void {

$ctx = svst_ctx();
$m = $ctx['match'];
$league = $ctx['league'];
$d = $ctx['detail'];
$is_live = $m['state'] === 'live';
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <nav class="m7-crumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a><span>/</span>
            <a href="<?php echo esc_url(svst_url_league($league)); ?>"><?php echo esc_html(svst_league_name($league)); ?></a><span>/</span>
            <span><?php echo esc_html($m['home']['name'] . ' vs ' . $m['away']['name']); ?></span>
        </nav>

        <section class="m7-scoreboard m7-is-<?php echo esc_attr($m['state']); ?>" data-swap="scoreboard"<?php echo $is_live ? ' data-refresh="45"' : ''; ?>>
            <a class="m7-scoreboard-league" href="<?php echo esc_url(svst_url_league($league)); ?>">
                <?php echo svst_league_logo($league, 20); ?>
                <span><?php echo esc_html(svst_league_name($league)); ?></span>
                <?php if ($m['round']) : ?><span class="m7-scoreboard-round">· <?php echo esc_html(svst_round_label($m['round'])); ?></span><?php endif; ?>
            </a>
            <div class="m7-scoreboard-main">
                <div class="m7-scoreboard-team">
                    <?php echo svst_team_logo($m['home'], 72); ?>
                    <h2 class="m7-scoreboard-name"><?php echo esc_html($m['home']['name']); ?></h2>
                    <?php if ($d['goals']['home']) : ?><ul class="m7-scorers-list"><?php foreach ($d['goals']['home'] as $g) : ?><li><?php echo esc_html($g); ?></li><?php endforeach; ?></ul><?php endif; ?>
                </div>
                <div class="m7-scoreboard-center">
                    <?php if ($m['has_score']) : ?>
                        <div class="m7-scoreboard-score"><span><?php echo (int) $m['gh']; ?></span><i>-</i><span><?php echo (int) $m['ga']; ?></span></div>
                    <?php else : ?>
                        <div class="m7-scoreboard-time"><?php echo esc_html(svst_time($m['ts'])); ?></div>
                    <?php endif; ?>
                    <div class="m7-scoreboard-status">
                        <?php if ($is_live) : ?><span class="m7-dot"></span><?php endif; ?>
                        <?php echo esc_html(match ($m['state']) {
                            'upcoming' => svst_day_label(svst_time($m['ts'], 'Y-m-d')) . ' · ' . svst_time($m['ts'], 'd/m/Y'),
                            'done' => $m['sts'] === 'FT' ? 'Kết thúc' : 'Kết thúc · ' . $m['label'],
                            default => $m['label'],
                        }); ?>
                    </div>
                    <?php if (is_numeric($m['hth']) && $m['state'] !== 'upcoming') : ?><div class="m7-scoreboard-ht">Hiệp 1: <?php echo (int) $m['hth'] . ' - ' . (int) $m['hta']; ?></div><?php endif; ?>
                    <?php if (is_numeric($m['pnh'])) : ?><div class="m7-scoreboard-ht">Luân lưu: <?php echo (int) $m['pnh'] . ' - ' . (int) $m['pna']; ?></div><?php endif; ?>
                </div>
                <div class="m7-scoreboard-team">
                    <?php echo svst_team_logo($m['away'], 72); ?>
                    <h2 class="m7-scoreboard-name"><?php echo esc_html($m['away']['name']); ?></h2>
                    <?php if ($d['goals']['away']) : ?><ul class="m7-scorers-list"><?php foreach ($d['goals']['away'] as $g) : ?><li><?php echo esc_html($g); ?></li><?php endforeach; ?></ul><?php endif; ?>
                </div>
            </div>
            <ul class="m7-scoreboard-meta">
                <li><?php echo svst_icon('calendar'); ?><?php echo esc_html(svst_time($m['ts'], 'H:i') . ' · ' . svst_day_long(svst_time($m['ts'], 'Y-m-d'))); ?></li>
                <?php if ($m['venue']) : ?><li><?php echo svst_icon('pin'); ?><?php echo esc_html($m['venue'] . ($m['city'] ? ', ' . $m['city'] : '')); ?></li><?php endif; ?>
                <?php if ($m['referee']) : ?><li><?php echo svst_icon('whistle'); ?><?php echo esc_html($m['referee']); ?></li><?php endif; ?>
            </ul>
        </section>

        <div class="m7-layout">
            <div class="m7-layout-main">
                <?php svst_part('match-tabs', ['m' => $m, 'league' => $league, 'd' => $d]); ?>
            </div>
            <aside class="m7-layout-side">
                <?php foreach (['home', 'away'] as $side) :
                    $next = $d['context'][$side]['next'];
                    if (!$next) {
                        continue;
                    } ?>
                    <section class="m7-card m7-widget">
                        <header class="m7-widget-head"><h2><?php echo esc_html($m[$side]['name']); ?> sắp đấu</h2></header>
                        <div class="m7-league-body">
                            <?php foreach (array_slice($next, 0, 4) as $x) {
                                svst_part('match-row', ['m' => $x, 'show_date' => true]);
                            } ?>
                        </div>
                    </section>
                <?php endforeach; ?>
                <?php svst_part('side-widgets', ['only' => ['upcoming']]); ?>
            </aside>
        </div>
    </div>
</main>
<?php
get_footer();
}

svst_view();
