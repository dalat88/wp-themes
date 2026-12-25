<?php
defined('ABSPATH') || exit;

$s = s157_lot_stats('mb', 30);
$draws = array();
foreach (array('mb', 'mt', 'mn') as $region) {
    $draws[$region] = s157_lot_history($region, 1);
}
$cats = '';
foreach (s157_post_cats() as $c) {
    $cats .= '<li><a href="' . esc_url($c['url']) . '">' . esc_html($c['name']) . '</a></li>';
}
?>
<div class="s157-container s157-sheet">
    <section class="s157-study" data-study data-mb="<?php echo esc_attr(s157_day_line('mb')); ?>" data-mt="<?php echo esc_attr(s157_day_line('mt')); ?>" data-mn="<?php echo esc_attr(s157_day_line('mn')); ?>">
        <div class="s157-study-say">
            <h1>Thống kê xổ số theo số kỳ bạn chọn</h1>
            <div class="s157-turner" role="group" aria-label="Chọn miền">
                <button type="button" data-region="mb" aria-pressed="true">Miền Bắc</button>
                <button type="button" data-region="mt" aria-pressed="false">Miền Trung</button>
                <button type="button" data-region="mn" aria-pressed="false">Miền Nam</button>
            </div>
            <label class="s157-glide"><span>Đếm <output data-many><?php echo (int) $s['draws']; ?></output> kỳ gần nhất</span><input type="range" min="5" max="100" step="1" value="30" data-range></label>
            <?php if ($s['draws']) : ?>
                <p class="s157-study-span" data-span>Từ <?php echo esc_html(s157_time('d/m/Y', s157_day_ts($s['from'])) . ' tới ' . s157_time('d/m/Y', s157_day_ts($s['to']))); ?></p>
            <?php endif; ?>
        </div>
        <?php if ($s['draws']) : ?>
            <div class="s157-study-map"><?php echo s157_field_big($s) . s157_scale(min($s['count']), max($s['count'])); ?></div>
            <div class="s157-study-read" data-read aria-live="polite">
                <p class="s157-read-number" data-read-number><?php echo esc_html((string) array_key_first($s['hot'])); ?></p>
                <dl>
                    <div><dt>Đã về</dt><dd data-read-count><?php echo (int) reset($s['hot']); ?> lần</dd></div>
                    <div><dt>Mức trung bình</dt><dd data-read-mean><?php echo esc_html(number_format(array_sum($s['count']) / 100, 1, ',', '')); ?> lần</dd></div>
                    <div><dt>Đang vắng</dt><dd data-read-gap><?php echo (int) $s['gap'][array_key_first($s['hot'])]; ?> kỳ</dd></div>
                </dl>
                <p data-read-days>Chạm một ô trong bảng để đọc số đó.</p>
                <p class="s157-aside">Màu chỉ kể chuyện đã qua. Kỳ sau, cặp nào cũng có cơ hội như nhau.</p>
            </div>
        <?php else : ?>
            <?php echo s157_none($s, 'Chưa có kỳ nào để đếm.'); ?>
        <?php endif; ?>
    </section>
    <section class="s157-books">
        <h2>Trang ghi gần nhất</h2>
        <?php foreach ($draws as $region => $list) : ?>
            <div class="s157-bookrow s157-bookrow-<?php echo esc_attr($region); ?>">
                <p class="s157-bookrow-head"><a href="<?php echo esc_url(s157_url('lot-region', array($region))); ?>"><?php echo esc_html(S157_REGIONS[$region][1]); ?></a><span><?php echo esc_html($list['items'] ? s157_day_label($list['items'][0]['day']) : ''); ?></span></p>
                <?php echo s157_live('book-' . $region, $list['items'] ? s157_ledger($list['items'][0]) : s157_state($list, 'Chưa có kết quả.'), s157_draw_zone(), $list['items'][0]['day'] ?? ''); ?>
            </div>
        <?php endforeach; ?>
        <div class="s157-bookrow s157-bookrow-day">
            <?php echo s157_countdown(s157_region_next('mb'), 'Trang mới của miền Bắc lúc'); ?>
            <a class="s157-further" href="<?php echo esc_url(s157_url('lot-day')); ?>">Lật theo ngày</a>
            <?php if ($s['tops']) : ?>
                <figure>
                    <figcaption><h3>Giải đặc biệt nhảy thế nào</h3><p>Hai số cuối giải đặc biệt miền Bắc, <?php echo count($s['tops']); ?> kỳ, từ trái sang phải. Đường gãy không theo nhịp nào.</p></figcaption>
                    <?php echo s157_top_path($s['tops']); ?>
                </figure>
            <?php endif; ?>
        </div>
    </section>
    <?php if ($s['draws']) : ?>
        <section class="s157-charts">
            <figure>
                <figcaption><h2>Bao nhiêu số đang vắng</h2><p>Cột: số cặp đã vắng từng ấy kỳ. Vạch vàng: con số kỳ vọng nếu mọi kỳ hoàn toàn ngẫu nhiên.</p></figcaption>
                <?php echo s157_gap_bars($s['gap']); ?>
            </figure>
        </section>
    <?php endif; ?>
    <?php if ($reads = s157_posts(8)) : ?>
        <section class="s157-notes">
            <header>
                <h2>Ghi chú bên lề</h2>
                <ul><?php echo $cats; ?></ul>
                <a class="s157-further" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Đọc tất cả</a>
            </header>
            <?php echo s157_post_grid($reads); ?>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s157-prose s157-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
