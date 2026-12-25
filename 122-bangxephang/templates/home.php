<?php
defined('ABSPATH') || exit;

$towers = s286_tower_all();
$first = $towers[0] ?? null;
$next = s286_fb_hot(6, array_map('intval', S286_SITE['top_leagues']));
$next = $next['items'] ? $next : s286_fb_hot(6);
?>
<div class="s286-site-plan" data-lift>
    <section class="s286-lift">
        <h1>Bảng xếp hạng bóng&nbsp;đá, mỗi đội một tầng</h1>
        <?php if ($first) : ?>
            <p>Mỗi ô cửa là một trận. Nhà ai sáng đèn nhiều thì ở trên cao, dưới vạch đất là nhóm xuống hạng.</p>
            <nav aria-label="Chọn giải" class="s286-lift-panel" data-scroll>
                <?php foreach ($towers as $i => $t) : ?>
                    <a href="<?php echo esc_url($t['url']); ?>" data-call="<?php echo (int) $t['id']; ?>"<?php echo $i ? '' : ' aria-current="true"'; ?>><i aria-hidden="true"></i><?php echo esc_html($t['name']); ?></a>
                <?php endforeach; ?>
            </nav>
            <ul class="s286-lit-key">
                <li><i class="s286-lit-w"></i>thắng</li>
                <li><i class="s286-lit-d"></i>hoà</li>
                <li><i class="s286-lit-l"></i>thua</li>
                <li><i class="s286-lit-n"></i>chưa đá</li>
            </ul>
        <?php endif; ?>
    </section>
    <?php if ($first) : ?>
        <div class="s286-plots">
            <?php foreach ($towers as $i => $t) : ?>
                <section class="s286-plot" data-floor="<?php echo (int) $t['id']; ?>"<?php echo $i ? ' hidden' : ''; ?>>
                    <header><h2><?php echo esc_html($t['name']); ?></h2><p>mùa <?php echo esc_html($t['season']); ?>, đã đá tối đa <?php echo (int) $t['played']; ?> trên <?php echo (int) $t['total']; ?> trận mỗi đội</p></header>
                    <?php echo s286_tower($t); ?>
                    <p class="s286-plot-more"><a href="<?php echo esc_url($t['url']); ?>">Bảng đủ cột của <?php echo esc_html($t['name']); ?></a></p>
                </section>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <?php echo s286_state(s286_fb_table((int) S286_SITE['top_leagues'][0]), 'Chưa giải nào có bảng xếp hạng của mùa này.'); ?>
    <?php endif; ?>
</div>
<?php if ($first) : ?>
    <section class="s286-earth">
        <header>
            <h2>Bàn ghi là chiều cao, bàn thua là móng</h2>
            <p><?php echo esc_html($first['name']); ?>, xếp từ đội đầu bảng sang đội cuối bảng. Nhà cao móng nông là đội hiệu số tốt.</p>
        </header>
        <div class="s286-slider" data-scroll><?php echo s286_tower_skyline($first); ?></div>
    </section>
    <section class="s286-gaps">
        <header>
            <h2>Cách nhau mấy điểm</h2>
            <p>Ba ranh giới đáng để ý: ngôi đầu, suất dự cúp châu lục cao nhất và vạch xuống hạng.</p>
        </header>
        <div class="s286-slider"><table>
            <thead><tr><th scope="col">Giải</th><th scope="col">Ngôi đầu</th><th scope="col">Suất cúp cao nhất</th><th scope="col">Vạch xuống hạng</th></tr></thead>
            <tbody>
                <?php foreach ($towers as $t) : ?>
                    <tr><th scope="row"><a href="<?php echo esc_url($t['url']); ?>"><?php echo esc_html($t['name']); ?></a></th><?php foreach (s286_tower_gaps($t['rows']) as $gap) : ?><td><?php echo $gap ? '<b>' . (int) $gap[0] . '<small> điểm</small></b><span>' . esc_html($gap[1]) . '</span>' : 'không có'; ?></td><?php endforeach; ?></tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
<?php endif; ?>
<?php if ($next['items']) : ?>
    <section class="s286-knock">
        <h2>Những trận sắp đổi tầng</h2>
        <div class="s286-grouping-list"><?php echo implode('', array_map('s286_ui_event', $next['items'])); ?></div>
    </section>
<?php endif; ?>
<?php echo s286_posts_zone('Bảng tin sảnh', 3); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s286-prose s286-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
