<?php
defined('ABSPATH') || exit;
$ctx = knli_ctx();
$d = $ctx['data'];

if (is_wp_error($d)) {
    get_header();
    echo '<div class="knli-container"><section class="knli-frame">' . knli_empty($d->get_error_message()) . '</section></div>';
    get_footer();
    return;
}

$m = $d['match'];
$league = $m['league_info'];
$state = knli_state($m);
$score = knli_score($m);
$home_id = $m['home']['id'];
$side = fn ($tid) => (int) $tid === $home_id ? 'home' : 'away';

knli_jsonld(array(
    '@context' => 'https://schema.org',
    '@type' => 'SportsEvent',
    'name' => $m['home']['name'] . ' vs ' . $m['away']['name'],
    'sport' => 'Soccer',
    'startDate' => wp_date(DATE_ATOM, $m['ts'], new DateTimeZone(KNLI_TZ)),
    'eventStatus' => match ($state) {
        'off' => $m['code'] === 'PST' ? 'https://schema.org/EventPostponed' : 'https://schema.org/EventCancelled',
        default => 'https://schema.org/EventScheduled',
    },
    'url' => knli_match_url($m),
    'homeTeam' => array('@type' => 'SportsTeam', 'name' => $m['home']['name'], 'logo' => knli_media_url('teams', $m['home']['logo'])),
    'awayTeam' => array('@type' => 'SportsTeam', 'name' => $m['away']['name'], 'logo' => knli_media_url('teams', $m['away']['logo'])),
    'competitor' => array(
        array('@type' => 'SportsTeam', 'name' => $m['home']['name']),
        array('@type' => 'SportsTeam', 'name' => $m['away']['name']),
    ),
    'superEvent' => array('@type' => 'SportsEvent', 'name' => $league['name']),
) + ($m['venue'] ? array('location' => array('@type' => 'Place', 'name' => $m['venue'], 'address' => $m['city'] ?: $m['venue'])) : array()));

$panels = knli_match_sections($d);

$live_dates = array(knli_today('Ymd', -1), knli_today('Ymd'), knli_today('Ymd', 1));
$poll_date = knli_time($m['ts'], 'Ymd');
$poll = in_array($state, array('ns', 'live', 'ht'), true) && in_array($poll_date, $live_dates, true);

get_header();
?>
<div class="knli-container knli-gridbox">
    <div class="knli-flow">
        <?php echo knli_breadcrumbs(array(array('Giải đấu', knli_url('leagues')), array($league['name'], knli_league_url($league)), array($m['home']['name'] . ' vs ' . $m['away']['name']))); ?>
        <section class="knli-scoredesk knli-be-<?php echo esc_attr($state); ?>"<?php echo $poll ? ' data-live-date="' . esc_attr($poll_date) . '"' : ''; ?>>
            <p class="knli-scoredesk-series"><a href="<?php echo esc_url(knli_league_url($league)); ?>"><?php echo knli_img('leagues', $league['logo'], 'Logo ' . $league['name'], 20) . esc_html($league['name']); ?></a><?php echo $m['round'] ? ' · ' . esc_html(knli_round($m['round'])) : ''; ?></p>
            <div class="knli-scoredesk-prime" data-mid="<?php echo (int) $m['id']; ?>" data-ts="<?php echo (int) $m['ts']; ?>" data-state="<?php echo esc_attr($state); ?>">
                <div class="knli-scoredesk-club"><?php echo knli_img('teams', $m['home']['logo'], 'Logo ' . $m['home']['name'], 72, array('eager' => true)); ?><h2><?php echo esc_html($m['home']['name']); ?></h2></div>
                <div class="knli-scoredesk-middle">
                    <div class="knli-scoredesk-tally" data-score><?php echo $score ? '<b>' . $score[0] . '</b><i>-</i><b>' . $score[1] . '</b>' : '<i class="knli-bout-versusbox">vs</i>'; ?></div>
                    <span class="knli-scoredesk-state" data-status><?php echo esc_html($state === 'ns' ? 'Chưa bắt đầu' : knli_status_label($m)); ?></span>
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
                <div class="knli-scoredesk-club"><?php echo knli_img('teams', $m['away']['logo'], 'Logo ' . $m['away']['name'], 72, array('eager' => true)); ?><h2><?php echo esc_html($m['away']['name']); ?></h2></div>
            </div>
            <h2 class="knli-scoredesk-headtext"><?php echo esc_html($m['home']['name'] . ' vs ' . $m['away']['name']); ?></h2>
            <ul class="knli-scoredesk-about">
                <li><?php echo knli_icon('calendar'); ?><time datetime="<?php echo esc_attr(wp_date(DATE_ATOM, $m['ts'], new DateTimeZone(KNLI_TZ))); ?>"><?php echo esc_html(knli_time($m['ts'], 'H:i — d/m/Y')); ?></time></li>
                <?php if ($m['venue']) : ?><li><?php echo knli_icon('ball'); ?><?php echo esc_html($m['venue'] . ($m['city'] ? ', ' . $m['city'] : '')); ?></li><?php endif; ?>
                <?php if ($m['referee']) : ?><li>Trọng tài: <?php echo esc_html($m['referee']); ?></li><?php endif; ?>
            </ul>
        </section>

        <?php
        $posts = knli_match_posts($m['league'], $m['id']);
        if ($posts) :
            ?>
            <section class="knli-frame knli-mnews"><header class="knli-frame-lintel"><h2>Bài nhận định</h2></header><ul class="knli-mnews-items">
                <?php foreach ($posts as $p) : ?>
                    <li><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo get_the_post_thumbnail($p, 'thumbnail', array('loading' => 'lazy')); ?><span><b><?php echo esc_html(get_the_title($p)); ?></b><time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM, $p)); ?>"><?php echo esc_html(get_the_date('H:i d/m/Y', $p)); ?></time></span></a></li>
                <?php endforeach; ?>
            </ul></section>
        <?php endif; ?>
        <?php if ($panels) : ?>
            <section class="knli-frame" data-tabs>
                <div class="knli-tabbox" role="tablist" aria-label="Thông tin trận">
                    <?php $first = true;
                    foreach ($panels as $key => [$label]) : ?>
                        <button type="button" role="tab" id="knli-tab-<?php echo esc_attr($key); ?>" aria-controls="<?php echo esc_attr($key); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"<?php echo $first ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($label); ?></button>
                    <?php $first = false;
                    endforeach; ?>
                </div>
                <?php $first = true;
                foreach ($panels as $key => [$label, $html]) : ?>
                    <div class="knli-frame-inner" role="tabpanel" id="<?php echo esc_attr($key); ?>" aria-labelledby="knli-tab-<?php echo esc_attr($key); ?>"<?php echo $first ? '' : ' hidden'; ?>><?php echo $html; ?></div>
                <?php $first = false;
                endforeach; ?>
            </section>
        <?php else : ?>
            <section class="knli-frame"><?php echo knli_empty('Thông tin chi tiết sẽ được cập nhật gần giờ bóng lăn.'); ?></section>
        <?php endif; ?>
    </div>
    <aside class="knli-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
