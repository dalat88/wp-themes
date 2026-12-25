<?php
defined('ABSPATH') || exit;
$ctx = goar_ctx();
$target = $ctx['data']['target'];
$name = $ctx['data']['name'];
$gan = goar_lot_stat_gan($target);
$freq = goar_lot_stat_frequency($target, 30);
$ends = goar_lot_stat_head_tail($target, 30);
$max = max(array(1, ...array_values($freq['counts'])));
get_header();
?>
<div class="goar-holder">
    <?php echo goar_page_top(
        $ctx['canonical'] === goar_url('lotstats') ? array(array('Xổ số', goar_url('lottery')), array('Thống kê')) : array(array('Xổ số', goar_url('lottery')), array('Thống kê', goar_url('lotstats')), array($name)),
        'Thống kê xổ số ' . $name,
        'Tính trên các kỳ đã quay đủ giải, tới ngày ' . goar_time(strtotime($freq['to'] . ' 12:00'), 'd/m/Y') . '. Mỗi kỳ quay độc lập: số liệu cũ không cho biết kỳ tới ra số nào.'
    ); ?>
    <div class="goar-mesh">
        <div class="goar-roll">
            <nav class="goar-tabgroup goar-at-links" aria-label="Chọn miền">
                <?php foreach (goar_lot_regions() as $id => $r) : ?>
                    <a href="<?php echo esc_url($id === 'mb' ? goar_url('lotstats') : goar_lottery_url($id, '', 'lotstats')); ?>"<?php echo $id === $target ? ' aria-current="page"' : ''; ?>><?php echo esc_html($r['name']); ?></a>
                <?php endforeach; ?>
            </nav>

            <section class="goar-shelf">
                <header class="goar-shelf-capline"><h2>Cặp số lâu chưa về</h2></header>
                <div class="goar-lot-scroller">
                    <table class="goar-lot-prizes">
                        <thead><tr><th scope="col">Cặp số</th><th scope="col">Số kỳ chưa về</th><th scope="col">Về gần nhất</th><th scope="col">Lâu nhất từng có</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($gan, 0, 12, true) as $pair => $row) : ?>
                                <tr><th scope="row"><?php echo esc_html(sprintf('%02d', $pair)); ?></th><td><?php echo (int) $row['gap']; ?></td><td><?php echo $row['last'] !== '' ? esc_html(goar_time(strtotime($row['last'] . ' 12:00'), 'd/m/Y')) : '—'; ?></td><td><?php echo (int) $row['max']; ?> kỳ</td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="goar-shelf">
                <header class="goar-shelf-capline"><h2>Tần suất 00–99 <small><?php echo (int) $freq['draws']; ?> kỳ gần nhất</small></h2></header>
                <ol class="goar-lot-heat">
                    <?php foreach ($freq['counts'] as $pair => $n) : ?>
                        <li data-level="<?php echo (int) ceil($n / $max * 5); ?>"><b><?php echo esc_html(sprintf('%02d', $pair)); ?></b><span><?php echo (int) $n; ?></span></li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <section class="goar-shelf">
                <header class="goar-shelf-capline"><h2>Đầu và đuôi <small><?php echo (int) $ends['draws']; ?> kỳ gần nhất</small></h2></header>
                <div class="goar-lot-scroller">
                    <table class="goar-lot-prizes">
                        <thead><tr><th scope="col">Chữ số</th><th scope="col">Đứng đầu</th><th scope="col">Đứng cuối</th></tr></thead>
                        <tbody>
                            <?php foreach ($ends['head'] as $digit => $n) : ?>
                                <tr><th scope="row"><?php echo (int) $digit; ?></th><td><?php echo (int) $n; ?> lần</td><td><?php echo (int) $ends['tail'][$digit]; ?> lần</td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php echo goar_card('Thống kê theo tỉnh', goar_lot_provinces_nav('lotstats')) . goar_intro('lotstats'); ?>
        </div>
        <aside class="goar-vertical"><?php echo goar_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
