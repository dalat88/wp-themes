<?php
defined('ABSPATH') || exit;
NCU_API::prefetch(array('leagues.json', 'odds/' . ncu_today('Ymd') . '.json', 'odds/' . ncu_today('Ymd', 1) . '.json', 'odds/live.json'));
$rows = ncu_mk_next(48);
$sources = ncu_mk_sources($rows);
$sample = array_values(array_filter($rows, fn ($m) => count(array_filter(array_column($m['src'], 'mw'))) > 2))[0] ?? null;
$inplay = ncu_mk_inplay();
get_header();
?>
<div class="ncu-shellbox ncu-flow">
    <section class="ncu-foreword">
        <div>
            <h2>Nhà cái uy tín là nơi bạn kiểm tra được, không phải nơi được khen nhiều</h2>
            <p>Trang này không xếp hạng và không giới thiệu nhà cái nào. Bạn nhận được sáu câu hỏi để tự kiểm tra, cách nhận ra trang giả mạo và số liệu đo từ bảng giá thật.</p>
            <p class="ncu-foreword-refs"><a class="ncu-push" href="<?php echo esc_url(home_url('/tieu-chi-nha-cai-uy-tin/')); ?>">Đọc bộ tiêu chí</a><a class="ncu-push ncu-at-ghost" href="<?php echo esc_url(ncu_url('compare')); ?>">So sánh nguồn giá</a></p>
        </div>
        <aside><b>18+</b><p>Cá cược bị pháp luật giới hạn và có thể gây nghiện. Nội dung ở đây chỉ để tham khảo.</p><a href="<?php echo esc_url(home_url('/choi-co-trach-nhiem/')); ?>">Chơi có trách nhiệm <span aria-hidden="true">→</span></a></aside>
    </section>
    <header class="ncu-sechead"><h2>Sáu câu hỏi trước khi tin một nhà cái</h2></header>
    <?php echo ncu_checklist(); ?>
    <?php if ($sources) : ?>
        <header class="ncu-sechead"><h2>Các nguồn giá, đo từ <?php echo count($rows); ?> trận trong 48 giờ tới</h2><a href="<?php echo esc_url(ncu_url('compare')); ?>">Xem từng trận <span aria-hidden="true">→</span></a></header>
        <div class="ncu-measure"><section class="ncu-block ncu-origins">
            <table class="ncu-chart">
                <thead><tr><th class="ncu-at-team">Nguồn</th><th>Trận</th><th>Biên 1X2</th><th>Giá cao nhất</th></tr></thead>
                <tbody>
                    <?php foreach ($sources as $book => $s) : ?>
                        <tr><td class="ncu-at-team"><b><?php echo esc_html($book); ?></b></td><td><?php echo (int) $s['n']; ?></td><td><b><?php echo esc_html(number_format($s['margin'], 1, ',', '')); ?>%</b></td><td class="ncu-pricelist-bar" style="--ncu-v:<?php echo (int) round($s['best']); ?>%"><?php echo (int) round($s['best']); ?>%</td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="ncu-pricelist-note">Tên nguồn ghi đúng như nguồn dữ liệu cung cấp. Biên thấp nghĩa là giá sát hơn; nó không chứng minh đơn vị đó an toàn.</p>
        </section>
        <?php echo $sample ? '<section class="ncu-block">' . ncu_mk_compare_card($sample) . '</section>' : ''; ?></div>
    <?php endif; ?>
    <div class="ncu-trio">
        <?php echo ncu_topic('canh-bao', 'Cảnh báo') . ncu_topic('chon-loc', 'Chọn lọc') . ncu_topic('hieu-bang-gia', 'Hiểu bảng giá'); ?>
    </div>
    <div class="ncu-mosaic">
        <div class="ncu-flow">
            <?php echo $rows ? ncu_card('Tỷ lệ các trận đáng chú ý', ncu_mk_table(array_slice($rows, 0, 14), ncu_price_head(), 'ncu_price_row'), ncu_url('odds')) : ''; ?>
            <?php if ($inplay) : ?>
                <section class="ncu-block"><header class="ncu-block-crown"><h2><?php echo esc_html(NCU_SEO_PAGES['inplay']['label']); ?> <small><span data-count-live><?php echo count($inplay); ?></span> trận đang đá</small></h2><a href="<?php echo esc_url(ncu_url('inplay')); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo ncu_mk_inplay_html(6); ?></div></section>
            <?php endif; ?>
            <?php echo ncu_mk_posts('Cẩm nang mới'); ?>
            <?php echo ncu_intro('home'); ?>
        </div>
        <aside class="ncu-colbox">
            <?php echo ncu_card(NCU_SEO_PAGES['moves']['label'], ncu_mk_moves_list(array_slice(ncu_mk_moves(ncu_mk_followed($rows)), 0, 6)), ncu_url('moves')); ?>
            <?php get_template_part('parts/football-sidebar'); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
