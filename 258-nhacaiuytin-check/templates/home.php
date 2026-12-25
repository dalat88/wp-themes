<?php
defined('ABSPATH') || exit;
NCC_API::prefetch(array('leagues.json', 'odds/' . ncc_today('Ymd') . '.json', 'odds/' . ncc_today('Ymd', 1) . '.json', 'odds/live.json', 'sidebar.json'));
$rows = ncc_mk_next(48);
$sources = ncc_mk_sources($rows);
$sample = array_values(array_filter($rows, fn ($m) => count(array_filter(array_column($m['src'], 'mw'))) > 2))[0] ?? null;
$inplay = ncc_mk_inplay();
get_header();
?>
<div class="ncc-shellbox ncc-flow">
    <section class="ncc-utilities">
        <div class="ncc-tool">
            <h2>Mười câu trước khi tin một nhà cái</h2>
            <p class="ncc-tool-leadin">Mở trang bạn định kiểm tra ở một thẻ khác rồi trả lời từng câu. <a href="<?php echo esc_url(home_url('/muoi-cau-kiem-tra/')); ?>">Giải thích từng câu</a></p>
            <?php echo ncc_check_form(); ?>
        </div>
        <div class="ncc-tool-beside">
            <div class="ncc-tool">
                <h2>Máy tính biên</h2>
                <p class="ncc-tool-leadin">Nhập ba giá 1X2 để xem phần chênh nằm trong giá. <a href="<?php echo esc_url(home_url('/cach-tinh-bien/')); ?>">Cách tính</a></p>
                <?php echo ncc_margin_form($sample); ?>
            </div>
            <div class="ncc-tool ncc-by-note">
                <b>Trang này không xếp hạng</b>
                <p>Không có danh sách nhà cái nào ở đây. Bảng giá chỉ ghi tên nguồn đúng như dữ liệu gửi về.</p>
            </div>
        </div>
    </section>
    <?php if ($sources) : ?>
        <section class="ncc-letters" aria-label="Các nguồn giá">
            <?php foreach ($sources as $letter => $s) : ?>
                <div><b><?php echo esc_html($letter); ?></b><dl><dt>Biên 1X2</dt><dd><?php echo esc_html(number_format($s['margin'], 1, ',', '')); ?>%</dd><dt>Trận có giá</dt><dd><?php echo (int) $s['n']; ?></dd><dt>Lần có giá cao nhất</dt><dd><?php echo (int) round($s['best']); ?>%</dd></dl></div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
    <div class="ncc-lattice">
        <div class="ncc-flow">
            <?php echo $sample ? '<section class="ncc-pane"><header class="ncc-pane-heading"><h2>Một trận, nhiều nguồn giá</h2><a href="' . esc_url(ncc_url('compare')) . '">Trận khác <span aria-hidden="true">→</span></a></header>' . ncc_mk_compare_card($sample) . '</section>' : ''; ?>
            <?php echo $rows ? ncc_card('Giá các trận sắp đá', ncc_mk_table(array_slice($rows, 0, 12), ncc_tool_head(), 'ncc_tool_row'), ncc_url('odds')) : ''; ?>
            <?php if ($inplay) : ?>
                <section class="ncc-pane"><header class="ncc-pane-heading"><h2><?php echo esc_html(NCC_SEO_PAGES['inplay']['label']); ?> <small><span data-count-live><?php echo count($inplay); ?></span> trận đang đá</small></h2><a href="<?php echo esc_url(ncc_url('inplay')); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo ncc_mk_inplay_html(5); ?></div></section>
            <?php endif; ?>
            <?php echo ncc_mk_posts('Bài học mới'); ?>
            <?php echo ncc_intro('home'); ?>
        </div>
        <aside class="ncc-stackcol">
            <?php echo ncc_card(NCC_SEO_PAGES['moves']['label'], ncc_mk_moves_list(array_slice(ncc_mk_moves(ncc_mk_followed($rows)), 0, 7)), ncc_url('moves')); ?>
            <?php get_template_part('parts/football-sidebar'); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
