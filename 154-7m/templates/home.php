<?php
defined('ABSPATH') || exit;

function sm_view_home(): void {

$ctx = sm_ctx();
$live = $ctx['live']['matches'];
$leagues = $ctx['leagues'];
$spot = $ctx['spotlight'];
get_header();
?>
<main id="main" class="m7-main">
    <section class="m7-hero">
        <div class="m7-wrap">
            <div class="m7-hero-grid">
                <?php if ($spot) :
                    $m = $spot['match'];
                    $league = $spot['league']; ?>
                    <a class="m7-spot m7-is-<?php echo esc_attr($m['state']); ?>" href="<?php echo esc_url(sm_url_match($m)); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-state="<?php echo esc_attr($m['state']); ?>">
                        <span class="m7-spot-glow" aria-hidden="true"></span>
                        <span class="m7-spot-top">
                            <span class="m7-spot-league"><?php echo sm_league_logo($league, 22); ?><?php echo esc_html(sm_league_name($league)); ?><?php echo $m['round'] ? ' · ' . esc_html(sm_round_label($m['round'])) : ''; ?></span>
                            <span class="m7-spot-tag"><?php echo $m['state'] === 'live' ? '<span class="m7-dot"></span> Trực tiếp' : 'Tâm điểm'; ?></span>
                        </span>
                        <span class="m7-spot-main">
                            <span class="m7-spot-team"><?php echo sm_team_logo($m['home'], 96); ?><b><?php echo esc_html($m['home']['name']); ?></b></span>
                            <span class="m7-spot-center">
                                <?php if ($m['has_score']) : ?>
                                    <span class="m7-spot-score"><b data-gh><?php echo (int) $m['gh']; ?></b><i>:</i><b data-ga><?php echo (int) $m['ga']; ?></b></span>
                                    <span class="m7-spot-status" data-label><?php echo esc_html($m['label']); ?></span>
                                <?php else : ?>
                                    <span class="m7-spot-kick"><?php echo esc_html(sm_time($m['ts'])); ?></span>
                                    <span class="m7-spot-status"><?php echo esc_html(sm_day_label(sm_time($m['ts'], 'Y-m-d')) . ' · ' . sm_time($m['ts'], 'd/m')); ?></span>
                                    <span class="m7-countdown" data-countdown="<?php echo (int) $m['ts']; ?>"></span>
                                <?php endif; ?>
                            </span>
                            <span class="m7-spot-team"><?php echo sm_team_logo($m['away'], 96); ?><b><?php echo esc_html($m['away']['name']); ?></b></span>
                        </span>
                        <span class="m7-spot-foot">
                            <?php if ($m['venue']) : ?><span><?php echo sm_icon('pin'); ?><?php echo esc_html($m['venue']); ?></span><?php endif; ?>
                            <span class="m7-spot-cta">Trung tâm trận đấu <?php echo sm_icon('chev'); ?></span>
                        </span>
                    </a>
                <?php endif; ?>

                <div class="m7-glass m7-upnext">
                    <header class="m7-upnext-head"><h2>Sắp diễn ra</h2><a href="<?php echo esc_url(sm_url('fixtures')); ?>">Lịch đấu</a></header>
                    <?php if (!$ctx['next']) : ?><p class="m7-upnext-empty">Chưa có trận tâm điểm sắp tới.</p><?php endif; ?>
                    <?php foreach ($ctx['next'] as $n) :
                        $l = $leagues[$n['lg']] ?? ['id' => $n['lg'], 'name' => '']; ?>
                        <a class="m7-upnext-item" href="<?php echo esc_url(sm_url_match($n)); ?>">
                            <span class="m7-upnext-time"><b><?php echo esc_html(sm_time($n['ts'])); ?></b><small><?php echo esc_html(sm_day_label(sm_time($n['ts'], 'Y-m-d'))); ?></small></span>
                            <span class="m7-upnext-teams">
                                <span><?php echo sm_team_logo($n['home'], 18); ?><?php echo esc_html($n['home']['name']); ?></span>
                                <span><?php echo sm_team_logo($n['away'], 18); ?><?php echo esc_html($n['away']['name']); ?></span>
                            </span>
                            <span class="m7-upnext-league" title="<?php echo esc_attr(sm_league_name($l)); ?>"><?php echo sm_league_logo($l, 20); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if ($live) : ?>
                <div class="m7-hero-live">
                    <h2 class="m7-kicker"><span class="m7-dot"></span> Đang diễn ra</h2>
                    <div class="m7-livecards m7-scroll-x" data-scores="<?php echo esc_attr(sm_day()); ?>">
                        <?php foreach (array_slice($live, 0, 14) as $m) :
                            $league = $leagues[$m['lg']] ?? ['id' => $m['lg'], 'name' => '']; ?>
                            <a class="m7-livecard" href="<?php echo esc_url(sm_url_match($m)); ?>" data-mid="<?php echo (int) $m['id']; ?>" data-state="live">
                                <span class="m7-livecard-league"><?php echo sm_league_logo($league, 14); ?><?php echo esc_html(sm_league_name($league)); ?></span>
                                <span class="m7-livecard-row"><?php echo sm_team_logo($m['home'], 22); ?><span class="m7-livecard-name"><?php echo esc_html($m['home']['name']); ?></span><b data-gh><?php echo $m['has_score'] ? (int) $m['gh'] : 0; ?></b></span>
                                <span class="m7-livecard-row"><?php echo sm_team_logo($m['away'], 22); ?><span class="m7-livecard-name"><?php echo esc_html($m['away']['name']); ?></span><b data-ga><?php echo $m['has_score'] ? (int) $m['ga'] : 0; ?></b></span>
                                <span class="m7-livecard-min"><span data-label><?php echo esc_html($m['label']); ?></span></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <div class="m7-wrap m7-layout has-rail">
        <aside class="m7-layout-rail"><?php sm_part('league-nav'); ?></aside>
        <div class="m7-layout-main">
            <section class="m7-section" data-tabs>
                <header class="m7-section-head">
                    <h2 class="m7-heading">Trận cầu tâm điểm</h2>
                    <div class="m7-pills" role="tablist">
                        <?php $i = 0;
                        foreach ($ctx['hot_days'] as $day => $groups) : ?>
                            <button type="button" role="tab" class="m7-pill" data-tab="d<?php echo esc_attr($day); ?>" aria-selected="<?php echo $i++ ? 'false' : 'true'; ?>">
                                <?php echo esc_html(sm_day_label($day)); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </header>
                <?php $i = 0;
                foreach ($ctx['hot_days'] as $day => $groups) : ?>
                    <div data-panel="d<?php echo esc_attr($day); ?>"<?php echo $i++ ? ' hidden' : ''; ?>>
                        <?php sm_part('match-list', [
                            'groups' => $groups,
                            'empty' => 'Không có trận tâm điểm trong ngày.',
                            'scores_day' => $day === sm_day() ? $day : '',
                        ]); ?>
                        <a class="m7-more" href="<?php echo esc_url(sm_url('fixtures', $day === sm_day() ? '' : $day)); ?>">Toàn bộ lịch thi đấu <?php echo esc_html(mb_strtolower(sm_day_label($day))); ?> <?php echo sm_icon('chev'); ?></a>
                    </div>
                <?php endforeach; ?>
            </section>

            <?php if ($ctx['videos']) : ?>
                <section class="m7-section">
                    <header class="m7-section-head">
                        <h2 class="m7-heading">Video nổi bật</h2>
                        <a class="m7-link" href="<?php echo esc_url(sm_url('video')); ?>">Xem tất cả <?php echo sm_icon('chev'); ?></a>
                    </header>
                    <div class="m7-videogrid">
                        <?php foreach (array_slice($ctx['videos'], 0, 6) as $v) {
                            sm_part('video-card', ['v' => $v]);
                        } ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>
        <aside class="m7-layout-side">
            <?php sm_part('side-widgets', ['only' => ['results', 'standings']]); ?>
        </aside>
    </div>
</main>
<?php
sm_part('video-dialog');
get_footer();
}

sm_view();
