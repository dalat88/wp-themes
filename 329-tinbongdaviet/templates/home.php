<?php
defined('ABSPATH') || exit;

s256_warm(4, 5, array(340, 637));
$stories = s256_stories_fresh(9, S256_HOME_LEAGUES);
$tales = $stories['items'];
$lead = array_shift($tales);
$ladder = s256_fb_table(340);
$rows = $ladder['items'][0]['rows'] ?? array();
$second = s256_fb_table(637)['items'][0] ?? array();
$ours = array_merge(array_column(array_column($rows, 'team'), 'id'), array_column(array_column($second['rows'] ?? array(), 'team'), 'id'));
$pool = s256_pool(0, 5);
$ahead = array();
foreach ($pool['items'] as $e) {
    if ($e['state'] !== 'ft' && (in_array((int) $e['league']['id'], S256_HOME_LEAGUES, true) || in_array($e['home']['id'], $ours, true) || in_array($e['away']['id'], $ours, true))) {
        $ahead[s256_time('Y-m-d', $e['ts'])][] = $e;
    }
}
$ahead = array_slice($ahead, 0, 4, true);
$top = max(1, (int) ($rows[0]['pts'] ?? 1));
$clips = s256_clip_list('việt nam|v-?league|kim sang|hà nội fc|đội hình tiêu biểu', 4);
?>
<section class="s256-mural">
    <div class="s256-mural-in">
        <div class="s256-mural-text">
            <h1>Tin bóng đá Việt Nam</h1>
            <?php if ($lead) : ?>
                <h2><?php echo $lead['event']['url'] !== '' ? '<a href="' . esc_url($lead['event']['url']) . '">' . esc_html($lead['title']) . '</a>' : esc_html($lead['title']); ?></h2>
                <p><?php echo esc_html($lead['text']); ?></p>
            <?php else : ?>
                <h2>Chờ tiếng còi kế tiếp</h2>
                <?php echo s256_state($stories, 'Mấy ngày qua trong nước chưa có trận nào kết thúc. Lịch các ngày tới nằm ngay bên dưới.'); ?>
            <?php endif; ?>
        </div>
        <svg class="s256-mural-star" viewBox="0 0 400 400" aria-hidden="true"><path d="M200 205L200 10 246 142zM200 205L385 145 274 229zM200 205L315 363 200 283zM200 205L85 363 126 229zM200 205L15 145 154 142z"/><path d="M200 205L246 142 385 145zM200 205L274 229 315 363zM200 205L200 283 85 363zM200 205L126 229 15 145zM200 205L154 142 200 10z"/></svg>
    </div>
    <div class="s256-mural-base">
        <?php if ($lead) : ?>
            <div class="s256-mural-score">
                <?php foreach (array('home', 'away') as $at) : ?>
                    <p class="s256-mural-<?php echo esc_attr($at); ?>"><?php echo s256_logo($lead['event'][$at], 72); ?><span><?php echo esc_html($lead['event'][$at]['name']); ?></span></p>
                <?php endforeach; ?>
                <b><?php echo esc_html($lead['event']['home']['score'] . '–' . $lead['event']['away']['score']); ?></b>
                <small><?php echo esc_html($lead['event']['league']['name'] . ', ' . s256_time('d/m/Y', $lead['event']['ts'])); ?></small>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php if ($tales) : ?>
    <section class="s256-paste">
        <header><h2>Tranh tuần này</h2><a href="<?php echo esc_url(s256_url('stories')); ?>">Tranh của ngày khác</a></header>
        <div class="s256-stories"><?php echo implode('', array_map('s256_story', $tales)); ?></div>
    </section>
<?php endif; ?>
<section class="s256-call">
    <header><h2>Hẹn nhau trên khán đài</h2><a href="<?php echo esc_url(s256_url('pool-next')); ?>">Lịch bảy ngày</a></header>
    <?php if (!$ahead) : ?>
        <?php echo s256_state(s256_list(array(), $pool), 'Năm ngày tới chưa có trận nào được xếp lịch.'); ?>
    <?php endif; ?>
    <?php foreach ($ahead as $day => $set) : ?>
        <div class="s256-call-day">
            <h3><b><?php echo esc_html(s256_time('d', $set[0]['ts'])); ?></b><span><?php echo esc_html(s256_weekday($day)); ?><br>tháng <?php echo esc_html(s256_time('n', $set[0]['ts'])); ?></span></h3>
            <?php echo s256_live('call-' . $day, implode('', array_map('s256_ui_event', array_slice($set, 0, 6))), (bool) s256_event_pick($set, 'live')); ?>
        </div>
    <?php endforeach; ?>
</section>
<?php if ($rows) : ?>
    <section class="s256-stages">
        <header><h2>Bậc thang V-League</h2><a href="<?php echo esc_url(s256_url('standings')); ?>">Bảng đầy đủ</a></header>
        <ol>
            <?php foreach ($rows as $r) : ?>
                <li>
                    <svg viewBox="0 0 100 10" preserveAspectRatio="none" aria-hidden="true"><rect width="<?php echo esc_attr((string) max(6, round(100 * (int) $r['pts'] / $top, 1))); ?>" height="10"/></svg>
                    <span><?php echo (int) $r['rk']; ?></span><?php echo s256_logo($r['team'], 34); ?>
                    <?php echo $r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '">' . esc_html($r['team']['name']) . '</a>' : '<em>' . esc_html($r['team']['name']) . '</em>'; ?>
                    <b><?php echo (int) $r['pts']; ?> điểm</b>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>
<?php endif; ?>
<div class="s256-store">
    <?php echo s256_posts_zone('Lời bàn dưới tranh', 4); ?>
    <?php if ($clips['items']) : ?>
        <section class="s256-slidebox">
            <header><h2>Xem lại bằng hình</h2><a href="<?php echo esc_url(s256_url('highlights')); ?>">Thêm video</a></header>
            <div class="s256-video-grid"><?php echo implode('', array_map(fn ($v) => s256_video_card(array('title' => s256_clip_title($v['title'])) + $v), $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s256-prose s256-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
