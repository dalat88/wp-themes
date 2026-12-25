<?php
defined('ABSPATH') || exit;

$own = array_values(array_diff(S138_SITE['top_leagues'], array(2, 3)));
$first = s138_fb_teams((int) $own[0]);
$runs = s138_longest(array_slice($own, 0, 5));
$done = array_slice(array_reverse(s138_event_pick(s138_fb_league((int) $own[0])['items'], 'ft')), 0, 8);
?>
<section class="s138-opening">
    <div class="s138-container s138-opening-head">
        <h1>Phong độ đội&nbsp;bóng</h1>
        <p>Mười trận gần nhất của sáu đội đang lấy nhiều điểm nhất <?php echo esc_html($first['league']['name']); ?>. Dây đi lên là thắng, đi xuống là thua.</p>
    </div>
    <?php echo $first['items'] ? s138_form_table($first['items'], 6) : '<div class="s138-container">' . s138_state($first, 'Giải chưa có trận nào hoàn tất trong mùa này.') . '</div>'; ?>
    <nav class="s138-container s138-opening-more" aria-label="Phong độ từng giải">
        <ul>
            <?php foreach (s138_top_leagues() as $league) : ?>
                <li><a href="<?php echo esc_url(s138_url('form', array($league['id'], $league['name']))); ?>"><?php echo esc_html($league['name']); ?></a></li>
            <?php endforeach; ?>
        </ul>
    </nav>
</section>
<?php if ($runs) : ?>
    <section class="s138-hang" aria-labelledby="s138-hang-name">
        <div class="s138-container">
            <h2 id="s138-hang-name">Chuỗi đang dài nhất ở năm giải</h2>
            <div class="s138-hang-row">
                <?php foreach ($runs as $run) : ?>
                    <div class="s138-necklace">
                        <p class="s138-necklace-label"><b><?php echo $run['n']; ?></b> <?php echo esc_html($run['label']); ?></p>
                        <ol aria-hidden="true"><?php foreach (array_slice($run['marks'], -12) as $mark) : ?><li class="s138-drop-<?php echo strtolower($mark); ?>"></li><?php endforeach; ?></ol>
                        <p class="s138-necklace-team"><?php echo s138_logo($run['team'], 60); ?><b><?php echo esc_html($run['team']['name']); ?></b><small><?php echo esc_html($run['league']); ?></small></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<div class="s138-container">
    <?php if ($done) : ?>
        <section class="s138-newest" aria-labelledby="s138-newest-name">
            <header class="s138-knot-head"><h2 id="s138-newest-name">Hạt vừa xâu thêm</h2><a href="<?php echo esc_url(s138_url('results')); ?>">Kết quả từng ngày</a></header>
            <div class="s138-pool-list"><?php echo implode('', array_map('s138_ui_event', $done)); ?></div>
        </section>
    <?php endif; ?>
    <?php if ($reads = s138_posts(8)) : ?>
        <section class="s138-charms" aria-labelledby="s138-charms-name">
            <header class="s138-knot-head"><h2 id="s138-charms-name">Đọc một chuỗi trận</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Đủ bài viết</a></header>
            <?php echo s138_post_grid($reads); ?>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s138-prose s138-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
