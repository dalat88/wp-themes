<?php
defined('ABSPATH') || exit;

s252_warm(4, array(39, 340));
$stories = s252_stories_fresh(20, S252_SENDERS);
$clips = s252_clip_list('highlights?|bản tin|thế giới ngoại hạng', 6);
$hot = s252_fb_hot(40, S252_SITE['top_leagues']);
$next = array_slice(s252_event_pick($hot['items'], 'ns'), 0, 12);
$mails = s252_mails($stories['items'], $clips['items'], $next);
$sets = array('all' => 'Mới nhất', 'odd' => 'Ngược dòng, bất ngờ', 'clip' => 'Video', 'next' => 'Sắp đá');
$days = array();
foreach ($mails as $i => $m) {
    $days[s252_time('Y-m-d', $m['ts'])][] = $i;
}
$tables = array_filter(array_map('s252_fb_table', array(39, 340)), fn ($t) => $t['items']);
?>
<div class="s252-inbox" data-inbox>
    <section class="s252-inbox-list" aria-label="Danh sách tin">
        <header>
            <h1>Bóng đá mới nhất</h1>
            <p><?php echo $stories['at'] ? 'Đọc nguồn lúc ' . esc_html(s252_time('H:i', $stories['at'])) . ', giờ Việt Nam. Chấm xanh là tin của 12 giờ qua.' : 'Đang chờ nguồn tỷ số trả lời.'; ?></p>
            <div class="s252-inbox-sets" role="group" aria-label="Lọc hộp tin">
                <?php foreach ($sets as $key => $name) : ?>
                    <?php $n = count(array_filter($mails, fn ($m) => in_array($key, explode(' ', $m['boxes']), true))); ?>
                    <?php if ($n) : ?>
                        <button type="button" data-box="<?php echo esc_attr($key); ?>" aria-pressed="<?php echo $key === 'all' ? 'true' : 'false'; ?>"><?php echo esc_html($name); ?></button>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </header>
        <?php echo $stories['items'] ? '' : s252_state($stories, 'Mấy ngày qua các giải lớn chưa có trận nào kết thúc.'); ?>
        <?php foreach ($days as $day => $set) : ?>
            <div class="s252-inbox-day" data-day<?php echo $mails[$set[0]]['boxes'] === 'next' && count(array_filter($set, fn ($i) => $mails[$i]['boxes'] !== 'next')) === 0 ? ' hidden' : ''; ?>>
                <h2><?php echo esc_html(s252_day_label($day)); ?></h2>
                <ul><?php echo implode('', array_map(fn ($i) => s252_mail_row($mails[$i], $i === 0), $set)); ?></ul>
            </div>
        <?php endforeach; ?>
        <a class="s252-inbox-more" href="<?php echo esc_url(s252_url('stories')); ?>">Tin của những ngày trước<?php echo s252_icon('go', 18); ?></a>
    </section>
    <div class="s252-inbox-pane" data-pane>
        <button type="button" class="s252-inbox-back" data-back><?php echo s252_icon('left', 20); ?>Về hộp tin</button>
        <?php echo implode('', array_map(fn ($m, $i) => s252_mail_sheet($m, $mails, $i === 0), $mails, array_keys($mails))); ?>
        <div class="s252-inbox-aside">
            <?php foreach ($tables as $t) : ?>
                <?php echo s252_section($t['league']['name'], s252_rank_table($t['items'][0], (int) $t['league']['id'], 6, false), s252_url('standings', array($t['league']['id'], $t['league']['name'])), 'Cả bảng'); ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php echo s252_posts_zone('Thư của ban biên tập', 4); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s252-prose s252-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
