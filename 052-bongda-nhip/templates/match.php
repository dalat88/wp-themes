<?php
defined('ABSPATH') || exit;
$ctx = bznh_ctx();
$d = $ctx['data'];

if (is_wp_error($d)) {
    get_header();
    echo '<div class="bznh-casing"><section class="bznh-section">' . bznh_empty($d->get_error_message()) . '</section></div>';
    get_footer();
    return;
}

$m = $d['match'];
$league = $m['league_info'];
$state = bznh_state($m);
$score = bznh_score($m);
$home_id = $m['home']['id'];
$side = fn ($tid) => (int) $tid === $home_id ? 'home' : 'away';

bznh_jsonld(array(
    '@context' => 'https://schema.org',
    '@type' => 'SportsEvent',
    'name' => $m['home']['name'] . ' vs ' . $m['away']['name'],
    'sport' => 'Soccer',
    'startDate' => wp_date(DATE_ATOM, $m['ts'], new DateTimeZone(BZNH_TZ)),
    'eventStatus' => match ($state) {
        'off' => $m['code'] === 'PST' ? 'https://schema.org/EventPostponed' : 'https://schema.org/EventCancelled',
        default => 'https://schema.org/EventScheduled',
    },
    'url' => bznh_match_url($m),
    'homeTeam' => array('@type' => 'SportsTeam', 'name' => $m['home']['name'], 'logo' => bznh_media_url('teams', $m['home']['logo'])),
    'awayTeam' => array('@type' => 'SportsTeam', 'name' => $m['away']['name'], 'logo' => bznh_media_url('teams', $m['away']['logo'])),
    'competitor' => array(
        array('@type' => 'SportsTeam', 'name' => $m['home']['name']),
        array('@type' => 'SportsTeam', 'name' => $m['away']['name']),
    ),
    'superEvent' => array('@type' => 'SportsEvent', 'name' => $league['name']),
) + ($m['venue'] ? array('location' => array('@type' => 'Place', 'name' => $m['venue'], 'address' => $m['city'] ?: $m['venue'])) : array()));

$panels = bznh_match_sections($d);

$live_dates = array(bznh_today('Ymd', -1), bznh_today('Ymd'), bznh_today('Ymd', 1));
$poll_date = bznh_time($m['ts'], 'Ymd');
$poll = in_array($state, array('ns', 'live', 'ht'), true) && in_array($poll_date, $live_dates, true);

get_header();
?>
<div class="bznh-casing bznh-gridbox">
    <div class="bznh-channel">
        <?php echo bznh_breadcrumbs(array(array('Giải đấu', bznh_url('leagues')), array($league['name'], bznh_league_url($league)), array($m['home']['name'] . ' vs ' . $m['away']['name']))); ?>
        <section class="bznh-resultbox bznh-when-<?php echo esc_attr($state); ?>"<?php echo $poll ? ' data-live-date="' . esc_attr($poll_date) . '"' : ''; ?>>
            <p class="bznh-resultbox-comp"><a href="<?php echo esc_url(bznh_league_url($league)); ?>"><?php echo bznh_img('leagues', $league['logo'], 'Logo ' . $league['name'], 20) . esc_html($league['name']); ?></a><?php echo $m['round'] ? ' · ' . esc_html(bznh_round($m['round'])) : ''; ?></p>
            <div class="bznh-resultbox-primary" data-mid="<?php echo (int) $m['id']; ?>" data-ts="<?php echo (int) $m['ts']; ?>" data-state="<?php echo esc_attr($state); ?>">
                <div class="bznh-resultbox-crew"><?php echo bznh_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 72, array('eager' => true)); ?><h2><?php echo esc_html($m['home']['name']); ?></h2></div>
                <div class="bznh-resultbox-middle">
                    <div class="bznh-resultbox-tally" data-score><?php echo $score ? '<b>' . $score[0] . '</b><i>-</i><b>' . $score[1] . '</b>' : '<i class="bznh-gamebox-versus">vs</i>'; ?></div>
                    <span class="bznh-resultbox-standing" data-status><?php echo esc_html($state === 'ns' ? 'Chưa bắt đầu' : bznh_status_label($m)); ?></span>
                    <small data-extra><?php
                        $extra = array();
                        if ($m['hth'] !== null && $m['code'] !== '1H' && $state !== 'ns') {
                            $extra[] = 'HT ' . $m['hth'] . '-' . $m['hta'];
                        }
                        if ($m['pnh'] !== null) {
                            $extra[] = 'Pen ' . $m['pnh'] . '-' . $m['pna'];
                        }
                        echo esc_html(implode(' · ', $extra));
                    ?></small>
                </div>
                <div class="bznh-resultbox-crew"><?php echo bznh_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 72, array('eager' => true)); ?><h2><?php echo esc_html($m['away']['name']); ?></h2></div>
            </div>
            <h2 class="bznh-resultbox-topic"><?php echo esc_html($m['home']['name'] . ' vs ' . $m['away']['name']); ?></h2>
            <ul class="bznh-resultbox-particulars">
                <li><?php echo bznh_icon('calendar'); ?><time datetime="<?php echo esc_attr(wp_date(DATE_ATOM, $m['ts'], new DateTimeZone(BZNH_TZ))); ?>"><?php echo esc_html(bznh_time($m['ts'], 'H:i — d/m/Y')); ?></time></li>
                <?php if ($m['venue']) : ?><li><?php echo bznh_icon('ball'); ?><?php echo esc_html($m['venue'] . ($m['city'] ? ', ' . $m['city'] : '')); ?></li><?php endif; ?>
                <?php if ($m['referee']) : ?><li>Trọng tài: <?php echo esc_html($m['referee']); ?></li><?php endif; ?>
            </ul>
        </section>

        <?php
        $posts = bznh_match_posts($m['league'], $m['id']);
        if ($posts) :
            ?>
            <section class="bznh-section bznh-mnews"><header class="bznh-section-topline"><h2>Bài nhận định</h2></header><ul class="bznh-mnews-series">
                <?php foreach ($posts as $p) : ?>
                    <li><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo get_the_post_thumbnail($p, 'thumbnail', array('loading' => 'lazy')); ?><span><b><?php echo esc_html(get_the_title($p)); ?></b><time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM, $p)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y', $p)); ?></time></span></a></li>
                <?php endforeach; ?>
            </ul></section>
        <?php endif; ?>
        <?php if ($panels) : ?>
            <section class="bznh-section" data-tabs>
                <div class="bznh-tabkit" role="tablist" aria-label="Thông tin trận">
                    <?php $first = true;
                    foreach ($panels as $key => [$label]) : ?>
                        <button type="button" role="tab" id="bznh-tab-<?php echo esc_attr($key); ?>" aria-controls="<?php echo esc_attr($key); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"<?php echo $first ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($label); ?></button>
                    <?php $first = false;
                    endforeach; ?>
                </div>
                <?php $first = true;
                foreach ($panels as $key => [$label, $html]) : ?>
                    <div class="bznh-section-content" role="tabpanel" id="<?php echo esc_attr($key); ?>" aria-labelledby="bznh-tab-<?php echo esc_attr($key); ?>"<?php echo $first ? '' : ' hidden'; ?>><?php echo $html; ?></div>
                <?php $first = false;
                endforeach; ?>
            </section>
        <?php else : ?>
            <section class="bznh-section"><?php echo bznh_empty('Thông tin chi tiết sẽ được cập nhật gần giờ bóng lăn.'); ?></section>
        <?php endif; ?>
    </div>
    <aside class="bznh-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
