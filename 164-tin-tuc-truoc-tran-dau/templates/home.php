<?php
defined('ABSPATH') || exit;

$list = s140_focus(8);
$set = $list['items'];
usort($set, fn ($a, $b) => $a['event']['ts'] <=> $b['event']['ts']);
$first = $set[0] ?? null;
$today = s140_fb_day(s140_day());
$soon = s140_event_pick($today['items'], 'ns');
usort($soon, fn ($a, $b) => array(-$a['hot'], $a['ts']) <=> array(-$b['hot'], $b['ts']));
$soon = array_slice($soon, 0, 8);
usort($soon, fn ($a, $b) => $a['ts'] <=> $b['ts']);
$posts = s140_posts(9);
?>
<section class="s140-launch">
    <h1>Tin tức trước trận&nbsp;đấu</h1>
    <?php if ($first) :
        $e = $first['event'];
        $left = max(0, $e['ts'] - time());
        ?>
        <p class="s140-launch-clock"><span>T−</span><b data-minus="<?php echo (int) $e['ts']; ?>"><?php echo esc_html(sprintf('%02d:%02d:%02d', intdiv($left, 3600), intdiv($left, 60) % 60, $left % 60)); ?></b></p>
        <div class="s140-launch-match">
            <p><?php echo s140_logo($e['home'], 44); ?><b><?php echo esc_html($e['home']['name']); ?></b><span>gặp</span><?php echo s140_logo($e['away'], 44); ?><b><?php echo esc_html($e['away']['name']); ?></b></p>
            <small><?php echo esc_html($e['league']['name'] . ', ' . s140_time('H:i d/m/Y', $e['ts'])); ?></small>
            <?php if ($e['url'] !== '') : ?><a href="<?php echo esc_url($e['url']); ?>">Mở hồ sơ trận</a><?php endif; ?>
        </div>
    <?php else : ?>
        <?php echo s140_none($list, 'Chưa có trận lớn nào trong bảy ngày tới để đếm ngược.'); ?>
    <?php endif; ?>
</section>
<?php if ($set) : ?>
    <section class="s140-preflight" aria-labelledby="s140-preflight-name">
        <header class="s140-block-head"><h2 id="s140-preflight-name">Danh sách kiểm</h2><p>Ô có dấu là nguồn đã có tin. Ô trống là còn chờ.</p></header>
        <ol>
            <?php foreach ($set as $m) :
                $e = $m['event'];
                $checks = s140_checks($m);
                ?>
                <li>
                    <h3><?php echo $e['url'] !== '' ? '<a href="' . esc_url($e['url']) . '">' . esc_html($e['home']['name']) . '<br>' . esc_html($e['away']['name']) . '</a>' : esc_html($e['home']['name']) . '<br>' . esc_html($e['away']['name']); ?><small><?php echo count(array_filter($checks)); ?> trên <?php echo count($checks); ?> mục</small></h3>
                    <dl><?php foreach ($checks as $name => $value) : ?><div<?php echo $value === '' ? ' class="s140-preflight-off"' : ''; ?>><?php echo s140_tick($value !== ''); ?><dt><?php echo esc_html($name); ?></dt><dd><?php echo esc_html($value !== '' ? $value : 'đang chờ'); ?></dd></div><?php endforeach; ?></dl>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>
<?php endif; ?>
<div class="s140-bay">
    <section aria-labelledby="s140-soon-name">
        <header class="s140-block-head"><h2 id="s140-soon-name">Còn lại hôm nay</h2><a href="<?php echo esc_url(s140_url('fixtures')); ?>">Bảng giờ đầy đủ</a></header>
        <?php echo $soon ? '<div class="s140-cluster-list">' . implode('', array_map('s140_ui_event', $soon)) . '</div>' : s140_none($today, 'Mọi trận hôm nay đã bắt đầu. Bảng giờ ngày mai nằm ở lịch thi đấu.'); ?>
    </section>
    <?php if ($posts) : ?>
        <section aria-labelledby="s140-history-name">
            <header class="s140-block-head"><h2 id="s140-history-name">Nhật ký bài viết</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mọi bài</a></header>
            <?php echo s140_post_grid($posts); ?>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s140-prose s140-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
