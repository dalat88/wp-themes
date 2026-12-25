<?php
defined('ABSPATH') || exit;

S170_Feed::many(array_map(fn ($g) => "lottery/vietlott/$g.json", array_keys(S170_VIETLOTT)));
$power = s170_vl('power655', 100);
$stations = array('power655', 'mega645', 'lotto535');
?>
<section class="s170-gauge">
    <div class="s170-outer s170-gauge-in">
        <header class="s170-gauge-head">
            <h1>Thống kê Vietlott theo mực nước</h1>
            <div class="s170-gauge-pick" role="group" aria-label="Chọn loại vé">
                <?php foreach ($stations as $i => $game) : ?>
                    <button type="button" data-pick="<?php echo esc_attr($game); ?>" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"><?php echo esc_html(S170_VIETLOTT[$game][0]); ?></button>
                <?php endforeach; ?>
            </div>
        </header>
        <?php
        foreach ($stations as $i => $game) {
            echo s170_station($game, $i === 0);
        }
        ?>
        <p class="s170-gauge-end">Mỗi kỳ quay độc lập với kỳ trước. Số vắng lâu không dễ ra hơn, số ra nhiều cũng vậy. <a href="<?php echo esc_url(s170_url('vl-stats')); ?>">Đổi số kỳ hoặc xem loại vé khác</a></p>
    </div>
</section>
<section class="s170-outer s170-stations">
    <header class="s170-section-head">
        <h2 class="s170-section-title">Bảy trạm, kỳ mới nhất</h2>
        <a class="s170-section-link" href="<?php echo esc_url(s170_url('vl-list')); ?>">Xem từng kỳ<?php echo s170_icon('go', 16); ?></a>
    </header>
    <ol>
        <?php foreach (array_keys(S170_VIETLOTT) as $game) : ?>
            <?php
            $list = s170_vl($game, 40);
            $draw = $list['items'][0] ?? null;
            ?>
            <li>
                <h3><a href="<?php echo esc_url(s170_url('vl-game', array($game))); ?>"><?php echo esc_html($list['name']); ?></a><?php if ($draw) : ?><small>#<?php echo esc_html($draw['ky'] . ', ' . s170_time('d/m', s170_day_ts($draw['day']))); ?></small><?php endif; ?></h3>
                <?php echo $draw ? s170_balls($draw['numbers'] ?: (array) ($draw['sets']['db'] ?? array()), $draw['special'], $game === 'keno' ? 's170-buoys-many' : '') : '<p class="s170-nil">Nguồn chưa có kỳ nào.</p>'; ?>
                <?php echo s170_flow($list['items']) ?: '<p class="s170-nil">Vé bộ ba chữ số, không tính tổng.</p>'; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
<?php if ($power['items']) : ?>
    <div class="s170-outer s170-lab">
        <section>
            <h2>Một kỳ Power có mấy số chẵn</h2>
            <p>Đếm trên <?php echo count($power['items']); ?> kỳ, chỉ tính sáu số chính.</p>
            <?php echo s170_even_split($power['items'], 6); ?>
        </section>
        <section>
            <h2>Cặp số Power từng ra cùng kỳ</h2>
            <p>Sáu cặp gặp nhiều nhất trong <?php echo count($power['items']); ?> kỳ. Có 1.485 cặp nên vài cặp trùng nhiều là chuyện thường.</p>
            <?php echo s170_pairs($power['items'], 6); ?>
        </section>
    </div>
<?php endif; ?>
<?php if ($reads = s170_posts(9)) : ?>
    <div class="s170-outer s170-journal">
        <?php echo s170_section('Sổ ghi chép của trạm', s170_post_grid($reads), (string) get_permalink((int) get_option('page_for_posts')), 'Mọi ghi chép'); ?>
    </div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s170-prose s170-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
