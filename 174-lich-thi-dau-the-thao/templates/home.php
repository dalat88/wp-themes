<?php
defined('ABSPATH') || exit;

$span = s197_sp_span(-1, 1);
$today = s197_sp_day(s197_day());
$counts = s197_event_counts($today['items']);
$sports = count(array_unique(array_column($today['items'], 'sport')));
$pool = s197_pool($span['items']);
$games = s197_es_next(4);
$posts = s197_posts(6);
?>
<div class="s197-shellbox s197-start">
    <h1>Lịch thi đấu thể thao, mỗi môn một làn</h1>
    <p><?php echo esc_html(s197_weekday(s197_day()) . ' ' . s197_time('d/m')); ?> có <b><?php echo count($today['items']); ?> trận</b> của <?php echo $sports; ?> môn, <b><?php echo (int) ($counts['live'] ?? 0); ?> trận</b> đang diễn ra. Giờ Việt Nam.</p>
</div>
<?php echo $pool !== '' ? $pool : '<div class="s197-shellbox">' . s197_state($span, 'Nguồn chưa có trận nào trong vài giờ tới.') . '</div>'; ?>
<p class="s197-shellbox s197-start-go"><a href="<?php echo esc_url(s197_url('sport-day')); ?>">Mở đủ lịch hôm nay<?php echo s197_icon('go', 18); ?></a><a href="<?php echo esc_url(s197_view_link('sport-done')); ?>">Xem trận đã xong<?php echo s197_icon('go', 18); ?></a></p>
<?php if ($today['items']) : ?>
    <section class="s197-shellbox s197-rush">
        <header>
            <h2>Giờ nào đông nhất</h2>
            <p>Mỗi cột là một giờ trong ngày, chiều cao theo số trận bắt đầu, màu theo môn.</p>
            <?php echo s197_tide_key($today['items']); ?>
        </header>
        <?php echo s197_tide($today['items']); ?>
    </section>
<?php endif; ?>
<div class="s197-shellbox s197-turn">
    <section class="s197-turn-games s197-hue-esports">
        <h2>Làn thể thao điện tử</h2>
        <?php echo $games['items'] ? '<div class="s197-turn-list">' . implode('', array_map('s197_ui_event', $games['items'])) . '</div>' : s197_state($games, 'Nguồn chưa xếp trận esports nào trong mười ngày tới.'); ?>
        <a class="s197-turn-go" href="<?php echo esc_url(s197_url('es-day')); ?>">Lịch thể thao điện tử</a>
    </section>
    <?php if ($posts) : ?>
        <section class="s197-turn-read">
            <h2>Kiến thức xếp lịch</h2>
            <?php echo s197_post_grid($posts); ?>
            <a class="s197-turn-go" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết</a>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s197-prose s197-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
