<?php
defined('ABSPATH') || exit;

$span = s199_sp_span(-2, 0);
$sets = s199_done($span['items']);
$all = array_sum(array_map('count', $sets));
$leagues = s199_sport_leagues_done($span['items']);
$pairs = array();
foreach ($sets as $sport => $items) {
    usort($items, fn ($a, $b) => abs((float) $b['home']['score'] - (float) $b['away']['score']) <=> abs((float) $a['home']['score'] - (float) $a['away']['score']));
    $pairs[$sport] = array($items[0], $items[count($items) - 1]);
}
$ones = array_filter(array_slice($leagues, 0, 2, true));
?>
<div class="s199-casing s199-desk">
    <section class="s199-zero">
        <header>
            <h1>Thống kê thể thao, đo từ vạch số 0</h1>
            <p>Bên nào thắng nhiều hơn, chủ nhà hay khách? Thước này đo trên <?php echo $all; ?> trận đã xong trong ba ngày, tính cả hôm nay.</p>
        </header>
        <?php echo $sets ? s199_balance($sets) : s199_none($span, 'Nguồn chưa có trận nào đã xong để đo.'); ?>
    </section>
    <?php if ($ones) : ?>
        <section class="s199-sizes">
            <h2>Mỗi trận bao nhiêu điểm, bao nhiêu bàn</h2>
            <p class="s199-desk-say">Trung bình tổng điểm hai bên, lấy các giải đấu nhiều trận nhất ba ngày qua.</p>
            <div class="s199-sizes-two">
                <?php foreach ($ones as $sport => $list) : ?>
                    <div>
                        <h3><?php echo esc_html(S199_SPORTS[$sport][0]); ?></h3>
                        <?php echo s199_lengths(array_slice($list, 0, 7), S199_SPORTS[$sport][1]); ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <a class="s199-desk-go" href="<?php echo esc_url(s199_url('sport-stats')); ?>">Đo thêm các môn và giải khác</a>
        </section>
    <?php endif; ?>
    <?php if ($pairs) : ?>
        <section class="s199-extremes">
            <h2>Trận lệch nhất và trận sát nhất</h2>
            <p class="s199-desk-say">Thanh nghiêng trái là chủ nhà hơn, nghiêng phải là khách hơn. Mỗi môn một thang đo, thanh chạm mép là vượt thang.</p>
            <?php foreach ($pairs as $sport => $two) : ?>
                <div class="s199-extremes-row">
                    <h3><?php echo esc_html(S199_SPORTS[$sport][0]); ?></h3>
                    <div><?php echo s199_ui_event($two[0]) . s199_ui_event($two[1]); ?></div>
                </div>
            <?php endforeach; ?>
            <a class="s199-desk-go" href="<?php echo esc_url(s199_view_link('sport-done')); ?>">Đo mọi trận đã xong</a>
        </section>
    <?php endif; ?>
    <?php if ($reads = s199_posts(6)) : ?>
        <section class="s199-shelfmark">
            <h2>Tư liệu đọc số</h2>
            <p class="s199-desk-say">Cách hiểu một con số trước khi đem nó ra so sánh.</p>
            <?php echo s199_post_grid($reads); ?>
            <a class="s199-desk-go" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả tư liệu</a>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s199-prose s199-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
