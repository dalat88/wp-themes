<?php
defined('ABSPATH') || exit;

$ids = array(39, 140, 135, 78, 61);
$tables = array();
foreach ($ids as $id) {
    $tables[$id] = s147_fb_table($id);
}
$cats = s147_post_cats();
?>
<section class="s147-globe">
    <div class="s147-globe-say">
        <h1>Bóng đá châu Âu</h1>
        <p>Năm giải lớn là năm tuyến màu. Dải tím nhạt nối thành phố của năm đội đang dẫn đầu.</p>
        <div class="s147-globe-keys" role="group" aria-label="Chọn tuyến">
            <?php foreach ($tables as $id => $t) : ?>
                <button type="button" class="<?php echo esc_attr(s147_line_class($id)); ?>" data-line="<?php echo (int) $id; ?>" aria-pressed="false"><?php echo s147_bullet($id) . '<span>' . esc_html($t['league']['country'] ?: $t['league']['name']) . '</span>'; ?></button>
            <?php endforeach; ?>
        </div>
        <?php foreach ($tables as $id => $t) : ?>
            <div class="s147-globe-top <?php echo esc_attr(s147_line_class($id)); ?>" data-top="<?php echo (int) $id; ?>"<?php echo $id === $ids[0] ? '' : ' hidden'; ?>>
                <h2><?php echo esc_html($t['league']['name']); ?></h2>
                <?php if ($t['items']) : ?>
                    <ol>
                        <?php foreach (array_slice($t['items'][0]['rows'], 0, 6) as $r) : ?>
                            <li><i><?php echo (int) $r['rk']; ?></i><?php echo s147_who($r['team'], 22); ?><b><?php echo (int) $r['pts']; ?></b></li>
                        <?php endforeach; ?>
                    </ol>
                    <a href="<?php echo esc_url(s147_url('standings', array($id, $t['league']['name']))); ?>">Trọn bảng điểm</a>
                <?php else : ?>
                    <?php echo s147_state($t, 'Giải chưa có thứ hạng.'); ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="s147-globe-sheet" tabindex="0" role="group" aria-label="Bản đồ, kéo ngang để xem hết"><?php echo s147_map($tables); ?></div>
</section>
<section class="s147-envelope s147-chart">
    <h2>Các chặng gần nhất</h2>
    <?php foreach ($ids as $id) : ?>
        <?php
        $season = s147_fb_league($id);
        $past = array_slice(array_filter($season['items'], fn ($e) => $e['state'] === 'ft'), -2);
        $next = array_slice(array_filter($season['items'], fn ($e) => in_array($e['state'], array('live', 'ns'), true)), 0, 5 - count($past));
        ?>
        <div class="s147-route <?php echo esc_attr(s147_line_class($id)); ?>">
            <h3><a href="<?php echo esc_url($season['league']['url']); ?>"><?php echo s147_bullet($id) . '<span>' . esc_html($season['league']['name']) . '</span>'; ?></a></h3>
            <div class="s147-route-run"><?php echo $past || $next ? implode('', array_map('s147_stop', array_merge($past, $next))) : s147_none($season, 'Tuyến này chưa có lịch.'); ?></div>
        </div>
    <?php endforeach; ?>
</section>
<section class="s147-express">
    <div class="s147-envelope">
        <header>
            <h2>Ba tuyến xuyên lục địa</h2>
            <p>Vòng phân hạng: tám đội trên cùng vào thẳng vòng 16 đội.</p>
        </header>
        <div class="s147-express-set">
            <?php foreach (array(2, 3, 848) as $id) : ?>
                <?php $t = s147_fb_table($id); ?>
                <div class="s147-carriage <?php echo esc_attr(s147_line_class($id)); ?>">
                    <h3><?php echo s147_bullet($id); ?><a href="<?php echo esc_url(s147_url('standings', array($id, $t['league']['name']))); ?>"><?php echo esc_html($t['league']['name']); ?></a></h3>
                    <?php if ($t['items']) : ?>
                        <ol>
                            <?php foreach (array_slice($t['items'][0]['rows'], 0, 8) as $r) : ?>
                                <li><i><?php echo (int) $r['rk']; ?></i><?php echo s147_who($r['team'], 24); ?><b><?php echo (int) $r['pts']; ?></b></li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else : ?>
                        <?php echo s147_state($t, 'Cúp chưa vào vòng đấu bảng.'); ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php if (s147_posts(1)) : ?>
    <section class="s147-envelope s147-reading">
        <header>
            <h2>Đọc trên tàu</h2>
            <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mọi bài viết</a>
        </header>
        <div class="s147-reading-set">
            <?php foreach ($cats as $i => $c) : ?>
                <div class="s147-branch s147-stripe-<?php echo $i + 1; ?>">
                    <h3><a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['name']); ?></a></h3>
                    <?php echo implode('', array_map('s147_ui_post', s147_posts($i ? 2 : 5, $c['slug']))); ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s147-prose s147-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
