<?php
defined('ABSPATH') || exit;
$ctx = knmw_ctx();
$d = $ctx['data'];

if (is_wp_error($d)) {
    get_header();
    echo '<div class="knmw-outer"><section class="knmw-slab">' . knmw_empty($d->get_error_message()) . '</section></div>';
    get_footer();
    return;
}

$m = $d['match'];
$league = $m['league_info'];
$state = knmw_state($m);
$score = knmw_score($m);
$home_id = $m['home']['id'];
$side = fn ($tid) => (int) $tid === $home_id ? 'home' : 'away';

knmw_jsonld(array(
    '@context' => 'https://schema.org',
    '@type' => 'SportsEvent',
    'name' => $m['home']['name'] . ' vs ' . $m['away']['name'],
    'sport' => 'Soccer',
    'startDate' => wp_date(DATE_ATOM, $m['ts'], new DateTimeZone(KNMW_TZ)),
    'eventStatus' => match ($state) {
        'off' => $m['code'] === 'PST' ? 'https://schema.org/EventPostponed' : 'https://schema.org/EventCancelled',
        default => 'https://schema.org/EventScheduled',
    },
    'url' => knmw_match_url($m),
    'homeTeam' => array('@type' => 'SportsTeam', 'name' => $m['home']['name'], 'logo' => knmw_media_url('teams', $m['home']['logo'])),
    'awayTeam' => array('@type' => 'SportsTeam', 'name' => $m['away']['name'], 'logo' => knmw_media_url('teams', $m['away']['logo'])),
    'competitor' => array(
        array('@type' => 'SportsTeam', 'name' => $m['home']['name']),
        array('@type' => 'SportsTeam', 'name' => $m['away']['name']),
    ),
    'superEvent' => array('@type' => 'SportsEvent', 'name' => $league['name']),
) + ($m['venue'] ? array('location' => array('@type' => 'Place', 'name' => $m['venue'], 'address' => $m['city'] ?: $m['venue'])) : array()));

$panels = knmw_match_sections($d);

$live_dates = array(knmw_today('Ymd', -1), knmw_today('Ymd'), knmw_today('Ymd', 1));
$poll_date = knmw_time($m['ts'], 'Ymd');
$poll = in_array($state, array('ns', 'live', 'ht'), true) && in_array($poll_date, $live_dates, true);

get_header();
?>
<div class="knmw-outer knmw-layout">
    <div class="knmw-listfeed">
        <?php echo knmw_breadcrumbs(array(array('Giải đấu', knmw_url('leagues')), array($league['name'], knmw_league_url($league)), array($m['home']['name'] . ' vs ' . $m['away']['name']))); ?>
        <section class="knmw-scorewin knmw-so-<?php echo esc_attr($state); ?>"<?php echo $poll ? ' data-live-date="' . esc_attr($poll_date) . '"' : ''; ?>>
            <p class="knmw-scorewin-contest"><a href="<?php echo esc_url(knmw_league_url($league)); ?>"><?php echo knmw_img('leagues', $league['logo'], 'Logo ' . $league['name'], 20) . esc_html($league['name']); ?></a><?php echo $m['round'] ? ' · ' . esc_html(knmw_round($m['round'])) : ''; ?></p>
            <div class="knmw-scorewin-major" data-mid="<?php echo (int) $m['id']; ?>" data-ts="<?php echo (int) $m['ts']; ?>" data-state="<?php echo esc_attr($state); ?>">
                <div class="knmw-scorewin-squad"><?php echo knmw_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 72, array('eager' => true)); ?><h2><?php echo esc_html($m['home']['name']); ?></h2></div>
                <div class="knmw-scorewin-inside">
                    <div class="knmw-scorewin-scoreline" data-score><?php echo $score ? '<b>' . $score[0] . '</b><i>-</i><b>' . $score[1] . '</b>' : '<i class="knmw-bout-contra">vs</i>'; ?></div>
                    <span class="knmw-scorewin-situation" data-status><?php echo esc_html($state === 'ns' ? 'Chưa bắt đầu' : knmw_status_label($m)); ?></span>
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
                <div class="knmw-scorewin-squad"><?php echo knmw_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 72, array('eager' => true)); ?><h2><?php echo esc_html($m['away']['name']); ?></h2></div>
            </div>
            <h2 class="knmw-scorewin-topic"><?php echo esc_html($m['home']['name'] . ' vs ' . $m['away']['name']); ?></h2>
            <ul class="knmw-scorewin-data">
                <li><?php echo knmw_icon('calendar'); ?><time datetime="<?php echo esc_attr(wp_date(DATE_ATOM, $m['ts'], new DateTimeZone(KNMW_TZ))); ?>"><?php echo esc_html(knmw_time($m['ts'], 'H:i — d/m/Y')); ?></time></li>
                <?php if ($m['venue']) : ?><li><?php echo knmw_icon('ball'); ?><?php echo esc_html($m['venue'] . ($m['city'] ? ', ' . $m['city'] : '')); ?></li><?php endif; ?>
                <?php if ($m['referee']) : ?><li>Trọng tài: <?php echo esc_html($m['referee']); ?></li><?php endif; ?>
            </ul>
        </section>

        <?php
        $posts = knmw_match_posts($m['league'], $m['id']);
        if ($posts) :
            ?>
            <section class="knmw-slab knmw-mnews"><header class="knmw-slab-titlebar"><h2>Bài nhận định</h2></header><ul class="knmw-mnews-roster">
                <?php foreach ($posts as $p) : ?>
                    <li><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo get_the_post_thumbnail($p, 'thumbnail', array('loading' => 'lazy')); ?><span><b><?php echo esc_html(get_the_title($p)); ?></b><time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM, $p)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y', $p)); ?></time></span></a></li>
                <?php endforeach; ?>
            </ul></section>
        <?php endif; ?>
        <?php if ($panels) : ?>
            <section class="knmw-slab" data-tabs>
                <div class="knmw-tabbox" role="tablist" aria-label="Thông tin trận">
                    <?php $first = true;
                    foreach ($panels as $key => [$label]) : ?>
                        <button type="button" role="tab" id="knmw-tab-<?php echo esc_attr($key); ?>" aria-controls="<?php echo esc_attr($key); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"<?php echo $first ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($label); ?></button>
                    <?php $first = false;
                    endforeach; ?>
                </div>
                <?php $first = true;
                foreach ($panels as $key => [$label, $html]) : ?>
                    <div class="knmw-slab-middle" role="tabpanel" id="<?php echo esc_attr($key); ?>" aria-labelledby="knmw-tab-<?php echo esc_attr($key); ?>"<?php echo $first ? '' : ' hidden'; ?>><?php echo $html; ?></div>
                <?php $first = false;
                endforeach; ?>
            </section>
        <?php else : ?>
            <section class="knmw-slab"><?php echo knmw_empty('Thông tin chi tiết sẽ được cập nhật gần giờ bóng lăn.'); ?></section>
        <?php endif; ?>
    </div>
    <aside class="knmw-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
