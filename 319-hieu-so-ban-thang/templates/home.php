<?php
defined('ABSPATH') || exit;

$main = (int) S130_SITE['top_leagues'][0];
$table = s130_fb_table($main);
$rows = $table['items'][0]['rows'] ?? array();
$odd = s130_odd_ranks($rows);
$done = s130_last_done(6);
$next = s130_top_next(6);
$posts = s130_posts(6);
?>
<div class="s130-line0">
    <section class="s130-equation">
        <h1><span>Hiệu số</span> <span>bàn thắng</span></h1>
        <div class="s130-halves">
            <p class="s130-half-minus">Thủng nhiều hơn ghi thì lùi về bên này. Càng xa trục càng nguy.</p>
            <p class="s130-half-plus">Ghi nhiều hơn thủng thì vươn sang đây. Số trên trục là thứ hạng theo điểm.</p>
        </div>
        <?php if ($rows) : ?>
            <h2 class="s130-pin"><?php echo esc_html($table['league']['name'] . ' ' . s130_fb_season_name($main, $table['season'])); ?></h2>
            <?php echo s130_axis($rows); ?>
            <nav class="s130-others" aria-label="Trục số của giải khác">
                <?php foreach (s130_top_leagues() as $id => $l) : ?>
                    <?php if ((int) $id !== $main) : ?>
                        <a href="<?php echo esc_url(s130_url('standings', array($id, $l['name']))); ?>"><?php echo esc_html($l['name']); ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        <?php else : ?>
            <?php echo s130_none($table, 'Nguồn chưa có bảng điểm nên trục số còn để trống.'); ?>
        <?php endif; ?>
    </section>
    <?php if ($odd[0] || $odd[1]) : ?>
        <section class="s130-quote-out">
            <h2 class="s130-pin">Điểm nói một đằng, hiệu số nói một nẻo</h2>
            <div class="s130-halves">
                <?php foreach ($odd as $side => $teams) : ?>
                    <div class="<?php echo $side ? 's130-half-plus' : 's130-half-minus'; ?>">
                        <h3><?php echo $side ? 'Hiệu số đẹp hơn thứ hạng' : 'Thứ hạng đẹp hơn hiệu số'; ?></h3>
                        <ul>
                            <?php foreach ($teams as [$r, $by]) : ?>
                                <li><?php echo s130_who($r['team'], 34); ?><small>Hạng <?php echo (int) $r['rk']; ?> theo điểm, hạng <?php echo (int) $by; ?> theo hiệu số</small></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
    <section class="s130-past">
        <div class="s130-halves">
            <div class="s130-half-minus">
                <h2>Đã tính xong</h2>
                <?php echo $done ? implode('', array_map('s130_ui_event', $done)) : s130_gap('Chưa có đáp số', 'Chưa có trận nào của các giải lớn kết thúc trong những ngày qua.'); ?>
                <p><a class="s130-forward" href="<?php echo esc_url(s130_url('results')); ?>">Mọi kết quả</a></p>
            </div>
            <div class="s130-half-plus">
                <h2>Còn bỏ trống</h2>
                <?php echo $next ? implode('', array_map('s130_ui_event', $next)) : s130_gap('Chưa có phép tính mới', 'Các giải lớn chưa xếp trận cho những ngày tới.'); ?>
                <p><a class="s130-forward" href="<?php echo esc_url(s130_url('fixtures')); ?>">Mọi trận sắp đá</a></p>
            </div>
        </div>
    </section>
    <?php if ($posts) : ?>
        <section class="s130-reads">
            <h2 class="s130-pin">Đọc thêm hai bên trục</h2>
            <?php echo s130_post_grid($posts); ?>
            <p class="s130-reads-all"><a class="s130-forward" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mọi bài viết</a></p>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s130-prose s130-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
