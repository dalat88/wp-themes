<?php
defined('ABSPATH') || exit;
$ctx = gohu_ctx();
$target = $ctx['data']['target'];
$name = $ctx['data']['name'];
$gan = gohu_lot_stat_gan($target);
$freq = gohu_lot_stat_frequency($target, 30);
$ends = gohu_lot_stat_head_tail($target, 30);
$max = max(array(1, ...array_values($freq['counts'])));
get_header();
?>
<div class="gohu-casing">
    <?php echo gohu_page_top(
        $ctx['canonical'] === gohu_url('lotstats') ? array(array('Xổ số', gohu_url('lottery')), array('Thống kê')) : array(array('Xổ số', gohu_url('lottery')), array('Thống kê', gohu_url('lotstats')), array($name)),
        'Thống kê xổ số ' . $name,
        'Tính trên các kỳ đã quay đủ giải, tới ngày ' . gohu_time(strtotime($freq['to'] . ' 12:00'), 'd/m/Y') . '. Mỗi kỳ quay độc lập: số liệu cũ không cho biết kỳ tới ra số nào.'
    ); ?>
    <div class="gohu-matrix">
        <div class="gohu-newsline">
            <nav class="gohu-tablist gohu-has-links" aria-label="Chọn miền">
                <?php foreach (gohu_lot_regions() as $id => $r) : ?>
                    <a href="<?php echo esc_url($id === 'mb' ? gohu_url('lotstats') : gohu_lottery_url($id, '', 'lotstats')); ?>"<?php echo $id === $target ? ' aria-current="page"' : ''; ?>><?php echo esc_html($r['name']); ?></a>
                <?php endforeach; ?>
            </nav>

            <section class="gohu-unit">
                <header class="gohu-unit-header"><h2>Cặp số lâu chưa về</h2></header>
                <div class="gohu-lot-roll">
                    <table class="gohu-lot-prizes">
                        <thead><tr><th scope="col">Cặp số</th><th scope="col">Số kỳ chưa về</th><th scope="col">Về gần nhất</th><th scope="col">Lâu nhất từng có</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($gan, 0, 12, true) as $pair => $row) : ?>
                                <tr><th scope="row"><?php echo esc_html(sprintf('%02d', $pair)); ?></th><td><?php echo (int) $row['gap']; ?></td><td><?php echo $row['last'] !== '' ? esc_html(gohu_time(strtotime($row['last'] . ' 12:00'), 'd/m/Y')) : '—'; ?></td><td><?php echo (int) $row['max']; ?> kỳ</td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="gohu-unit">
                <header class="gohu-unit-header"><h2>Tần suất 00–99 <small><?php echo (int) $freq['draws']; ?> kỳ gần nhất</small></h2></header>
                <ol class="gohu-lot-heat">
                    <?php foreach ($freq['counts'] as $pair => $n) : ?>
                        <li data-level="<?php echo (int) ceil($n / $max * 5); ?>"><b><?php echo esc_html(sprintf('%02d', $pair)); ?></b><span><?php echo (int) $n; ?></span></li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <section class="gohu-unit">
                <header class="gohu-unit-header"><h2>Đầu và đuôi <small><?php echo (int) $ends['draws']; ?> kỳ gần nhất</small></h2></header>
                <div class="gohu-lot-roll">
                    <table class="gohu-lot-prizes">
                        <thead><tr><th scope="col">Chữ số</th><th scope="col">Đứng đầu</th><th scope="col">Đứng cuối</th></tr></thead>
                        <tbody>
                            <?php foreach ($ends['head'] as $digit => $n) : ?>
                                <tr><th scope="row"><?php echo (int) $digit; ?></th><td><?php echo (int) $n; ?> lần</td><td><?php echo (int) $ends['tail'][$digit]; ?> lần</td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php echo gohu_card('Thống kê theo tỉnh', gohu_lot_provinces_nav('lotstats')) . gohu_intro('lotstats'); ?>
        </div>
        <aside class="gohu-vertical"><?php echo gohu_lot_side(); ?></aside>
    </div>
</div>
<?php
get_footer();
