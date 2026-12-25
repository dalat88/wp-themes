<?php
defined('ABSPATH') || exit;

s255_warm(4, array(39));
s255_seasons_ready(array(39));
$stories = s255_stories_fresh(9, array(39, 45, 48, 40));
$tales = $stories['items'];
$lead = array_shift($tales);
$season = s255_fb_league(39);
$teams = s255_fb_teams(39)['items'];
$rounds = s255_fb_rounds($season['items']);
$now = s255_fb_round_now($rounds);
$next = s255_event_pick($season['items'], 'ns');
$table = s255_fb_table(39);
$rows = $table['items'][0]['rows'] ?? array();
$clips = s255_clip_list('ngoại hạng|premier league|arsenal|chelsea|liverpool|man (?:united|city|utd)', 4);
?>
<div class="s255-pub">
    <section class="s255-frame s255-frame-main">
        <h1>Tin Ngoại hạng Anh</h1>
        <?php if ($lead) : ?>
            <p class="s255-frame-when"><?php echo esc_html($lead['kind'] . '. ' . $lead['event']['league']['name'] . ', ' . s255_time('d/m', $lead['event']['ts'])); ?></p>
            <h2><?php echo $lead['event']['url'] !== '' ? '<a href="' . esc_url($lead['event']['url']) . '">' . esc_html($lead['title']) . '</a>' : esc_html($lead['title']); ?></h2>
            <div class="s255-frame-row">
                <div class="s255-frame-score" aria-hidden="true"><?php echo s255_logo($lead['event']['home'], 84); ?><b><?php echo esc_html($lead['event']['home']['score'] . '–' . $lead['event']['away']['score']); ?></b><?php echo s255_logo($lead['event']['away'], 84); ?></div>
                <p><?php echo esc_html($lead['text']); ?></p>
            </div>
        <?php else : ?>
            <?php echo s255_none($stories, 'Mấy ngày qua chưa có trận nào của các đội Anh kết thúc. Lịch vòng tới ghi ở bảng bên.'); ?>
        <?php endif; ?>
        <svg class="s255-frame-plan" viewBox="0 0 760 170" aria-hidden="true"><path d="M4 8h752v154H4zM380 8v154M4 46h86v78H4M756 46h-86v78h86"/><circle cx="380" cy="85" r="34"/><path class="s255-frame-run" d="M150 124c60 14 120-6 168-46M448 58c58-34 120-30 196 14"/><path d="m306 72 14 4-4 15M630 60l15 12-18 7M204 40l14 14M218 40l-14 14M520 116l14 14M534 116l-14 14"/></svg>
    </section>
    <section class="s255-easel">
        <h2><?php echo esc_html($now !== '' ? $now : 'Lịch vòng tới'); ?></h2>
        <?php echo $now !== '' ? s255_live('round', implode('', array_map('s255_ui_event', array_slice($rounds[$now], 0, 10))), (bool) s255_event_pick($rounds[$now], 'live')) : s255_none($season, 'Nguồn chưa có lịch mùa này.'); ?>
        <a href="<?php echo esc_url(s255_url('rounds')); ?>">Lịch cả mùa</a>
    </section>
</div>
<?php if ($rows) : ?>
    <section class="s255-wall">
        <div class="s255-wall-in">
            <header><h2>Chuyện từng đội</h2><p>Hai mươi tấm bảng, treo theo thứ hạng hiện tại.</p></header>
            <ul><?php echo implode('', array_map(fn ($r) => s255_slate($r, $teams, $next), $rows)); ?></ul>
        </div>
    </section>
<?php endif; ?>
<div class="s255-nook">
    <?php if ($tales) : ?>
        <section class="s255-mats">
            <header><h2>Tin trên lót cốc</h2><a href="<?php echo esc_url(s255_url('stories')); ?>">Tin theo ngày</a></header>
            <div class="s255-stories"><?php echo implode('', array_map('s255_story', $tales)); ?></div>
        </section>
    <?php endif; ?>
    <?php echo s255_posts_zone('Giấy dán trên quầy', 4); ?>
    <?php if ($clips['items']) : ?>
        <section class="s255-telly">
            <header><h2>Tivi góc quán</h2><a href="<?php echo esc_url(s255_url('video')); ?>">Thêm video</a></header>
            <div class="s255-video-grid"><?php echo implode('', array_map(fn ($v) => s255_video_card(array('title' => s255_clip_title($v['title'])) + $v), $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s255-prose s255-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
