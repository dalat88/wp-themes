<?php
defined('ABSPATH') || exit;
$ctx = gom_ctx();
$target = $ctx['data']['target'];
$name = $ctx['data']['name'];
$gan = gom_lot_stat_gan($target);
$freq = gom_lot_stat_frequency($target, 30);
$ends = gom_lot_stat_head_tail($target, 30);
$max = max(array(1, ...array_values($freq['counts'])));
get_header();
?>
<div class="gom-outer">
    <?php echo gom_page_top(
        $ctx['canonical'] === gom_url('lotstats') ? array(array('Xổ số', gom_url('lottery')), array('Thống kê')) : array(array('Xổ số', gom_url('lottery')), array('Thống kê', gom_url('lotstats')), array($name)),
        'Thống kê xổ số ' . $name,
        'Tính trên các kỳ đã quay đủ giải, tới ngày ' . gom_time(strtotime($freq['to'] . ' 12:00'), 'd/m/Y') . '. Mỗi kỳ quay độc lập: số liệu cũ không cho biết kỳ tới ra số nào.'
    ); ?>
    <div class="gom-matrix">
        <div class="gom-listfeed">
            <nav class="gom-tabstack gom-as-links" aria-label="Chọn miền">
                <?php foreach (gom_lot_regions() as $id => $r) : ?>
                    <a href="<?php echo esc_url($id === 'mb' ? gom_url('lotstats') : gom_lottery_url($id, '', 'lotstats')); ?>"<?php echo $id === $target ? ' aria-current="page"' : ''; ?>><?php echo esc_html($r['name']); ?></a>
                <?php endforeach; ?>
            </nav>

            <section class="gom-module">
                <header class="gom-module-caption"><h2>Cặp số lâu chưa về</h2></header>
                <div class="gom-lot-roll">
                    <table class="gom-lot-prizes">
                        <thead><tr><th scope="col">Cặp số</th><th scope="col">Số kỳ chưa về</th><th scope="col">Về gần nhất</th><th scope="col">Lâu nhất từng có</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($gan, 0, 12, true) as $pair => $row) : ?>
                                <tr><th scope="row"><?php echo esc_html(sprintf('%02d', $pair)); ?></th><td><?php echo (int) $row['gap']; ?></td><td><?php echo $row['last'] !== '' ? esc_html(gom_time(strtotime($row['last'] . ' 12:00'), 'd/m/Y')) : '—'; ?></td><td><?php echo (int) $row['max']; ?> kỳ</td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="gom-module">
                <header class="gom-module-caption"><h2>Tần suất 00–99 <small><?php echo (int) $freq['draws']; ?> kỳ gần nhất</small></h2></header>
                <ol class="gom-lot-heat">
                    <?php foreach ($freq['counts'] as $pair => $n) : ?>
                        <li data-level="<?php echo (int) ceil($n / $max * 5); ?>"><b><?php echo esc_html(sprintf('%02d', $pair)); ?></b><span><?php echo (int) $n; ?></span></li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <section class="gom-module">
                <header class="gom-module-caption"><h2>Đầu và đuôi <small><?php echo (int) $ends['draws']; ?> kỳ gần nhất</small></h2></header>
                <div class="gom-lot-roll">
                    <table class="gom-lot-prizes">
                        <thead><tr><th scope="col">Chữ số</th><th scope="col">Đứng đầu</th><th scope="col">Đứng cuối</th></tr></thead>
                        <tbody>
                            <?php foreach ($ends['head'] as $digit => $n) : ?>
                                <tr><th scope="row"><?php echo (int) $digit; ?></th><td><?php echo (int) $n; ?> lần</td><td><?php echo (int) $ends['tail'][$digit]; ?> lần</td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php echo gom_card('Thống kê theo tỉnh', gom_lot_provinces_nav('lotstats')) . gom_intro('lotstats'); ?>
        </div>
        <aside class="gom-vertical"><?php echo gom_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
