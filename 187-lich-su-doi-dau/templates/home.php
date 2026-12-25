<?php
defined('ABSPATH') || exit;

$list = s137_rivals(9);
$m = $list['items'][0] ?? null;
$rest = array_slice($list['items'], 1);
$done = array_slice(array_reverse(s137_event_pick(s137_fb_league((int) S137_SITE['top_leagues'][0])['items'], 'ft')), 0, 7);
?>
<section class="s137-versus">
    <h1><span>Lịch sử</span> <span>đối đầu</span></h1>
    <?php if ($m) :
        $e = $m['event'];
        $n = s137_h2h_count($m);
        ?>
        <div class="s137-versus-teams">
            <p class="s137-versus-home"><?php echo s137_logo($e['home'], 84); ?><span><?php echo esc_html($e['home']['name']); ?></span></p>
            <p class="s137-versus-away"><?php echo s137_logo($e['away'], 84); ?><span><?php echo esc_html($e['away']['name']); ?></span></p>
            <p class="s137-versus-count"><b><?php echo $n['home']; ?></b><small>lần thắng</small></p>
            <p class="s137-versus-count"><b><?php echo $n['away']; ?></b><small>lần thắng</small></p>
            <p class="s137-versus-draw"><b><?php echo $n['draw']; ?></b> hoà</p>
        </div>
        <ol class="s137-versus-log">
            <?php foreach (s137_meetings($m, 6) as $row) : ?>
                <li><span class="<?php echo $row['left'] > $row['right'] ? 's137-journal-won' : 's137-journal-not'; ?>"><?php echo s137_goal_bar($row['left']); ?><b><?php echo $row['left']; ?></b></span><time datetime="<?php echo esc_attr(s137_time('c', $row['e']['ts'])); ?>"><?php echo esc_html(s137_time('m/Y', $row['e']['ts'])); ?></time><span class="<?php echo $row['right'] > $row['left'] ? 's137-journal-won' : 's137-journal-not'; ?>"><b><?php echo $row['right']; ?></b><?php echo s137_goal_bar($row['right']); ?></span></li>
            <?php endforeach; ?>
        </ol>
        <p class="s137-versus-next"><span>Gặp lại lúc <b><?php echo esc_html(s137_time('H:i', $e['ts'])); ?></b>, <?php echo esc_html(s137_weekday(s137_time('Y-m-d', $e['ts'])) . ' ' . s137_time('d/m', $e['ts'])); ?></span><?php if ($e['url'] !== '') : ?><a href="<?php echo esc_url($e['url']); ?>">Xem trọn hồ sơ hai đội</a><?php endif; ?></p>
    <?php else : ?>
        <div class="s137-versus-none"><?php echo s137_state($list, 'Các cặp sắp đá chưa từng gặp nhau trong dữ liệu của nguồn.'); ?></div>
    <?php endif; ?>
</section>
<div class="s137-spine">
    <?php if ($rest) : ?>
        <section aria-labelledby="s137-rest-name">
            <h2 class="s137-spine-title" id="s137-rest-name"><span>Những cặp</span> <span>sắp gặp lại</span></h2>
            <div class="s137-rivals">
                <?php foreach ($rest as $r) :
                    $k = s137_h2h_count($r);
                    $v = $r['event'];
                    $wide = 48 / max($k['home'], $k['away'], 1);
                    ?>
                    <a class="s137-rival" href="<?php echo esc_url($v['url'] ?: s137_url('h2h')); ?>">
                        <span class="s137-rival-left"><?php echo s137_logo($v['home'], 32); ?><span><?php echo esc_html($v['home']['name']); ?></span><b><?php echo $k['home']; ?></b></span>
                        <span class="s137-rival-mid"><?php echo $k['draw']; ?> hoà</span>
                        <span class="s137-rival-right"><b><?php echo $k['away']; ?></b><span><?php echo esc_html($v['away']['name']); ?></span><?php echo s137_logo($v['away'], 32); ?></span>
                        <svg viewBox="0 0 100 4" preserveAspectRatio="none" aria-hidden="true"><rect class="s137-past-home" x="<?php echo round(50 - $k['home'] * $wide, 2); ?>" width="<?php echo round($k['home'] * $wide, 2); ?>" height="4"/><rect class="s137-past-away" x="50" width="<?php echo round($k['away'] * $wide, 2); ?>" height="4"/></svg>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
    <?php if ($done) : ?>
        <section aria-labelledby="s137-finished-name">
            <h2 class="s137-spine-title" id="s137-finished-name"><span>Vừa thêm</span> <span>vào lịch sử</span></h2>
            <div class="s137-cluster-list"><?php echo implode('', array_map('s137_ui_event', $done)); ?></div>
            <p class="s137-spine-more"><a href="<?php echo esc_url(s137_url('results')); ?>">Kết quả những ngày trước</a></p>
        </section>
    <?php endif; ?>
    <?php if ($reads = s137_posts(6)) : ?>
        <section aria-labelledby="s137-read-name">
            <h2 class="s137-spine-title" id="s137-read-name"><span>Chuyện cũ</span> <span>đọc thế nào</span></h2>
            <?php echo s137_post_grid($reads, 's137-zigzag'); ?>
            <p class="s137-spine-more"><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết</a></p>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s137-prose s137-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
