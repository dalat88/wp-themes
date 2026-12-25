<?php
defined('ABSPATH') || exit;
NCP_API::prefetch(array('leagues.json', 'odds/' . ncp_today('Ymd') . '.json', 'odds/' . ncp_today('Ymd', 1) . '.json', 'odds/live.json'));
$rows = ncp_mk_next(48);
$moves = ncp_mk_moves(ncp_mk_followed($rows));
$sources = ncp_mk_sources($rows);
$priced = array_values(array_filter($rows, 'ncp_best_prices'));
$inplay = ncp_mk_inplay();
get_header();
?>
<div class="ncp-casing ncp-listfeed">
    <ul class="ncp-kpis">
        <?php foreach (ncp_desk_figures($rows, ncp_mk_moves($rows)) as [$value, $label, $view]) : ?>
            <li><a href="<?php echo esc_url(ncp_url($view)); ?>"><b><?php echo esc_html($value); ?></b><span><?php echo esc_html($label); ?></span></a></li>
        <?php endforeach; ?>
    </ul>
    <div class="ncp-desk">
        <?php if ($sources) : ?>
            <section class="ncp-pane"><header class="ncp-pane-lintel"><h2>Các nguồn giá <small>tên theo dữ liệu gốc</small></h2><a href="<?php echo esc_url(home_url('/phuong-phap-do/')); ?>">Cách đo <span aria-hidden="true">→</span></a></header>
                <div class="ncp-pane-inner"><?php echo ncp_source_bars($sources); ?><p class="ncp-pricing-note">Biên thấp nghĩa là giá sát hơn; nó không chứng minh đơn vị đó đáng tin. Trang không xếp hạng và không giới thiệu đơn vị nào. 18+.</p></div></section>
        <?php endif; ?>
        <?php echo ncp_card('Giá thay đổi nhiều nhất', ncp_mk_moves_list(array_slice($moves, 0, 6)), ncp_url('moves')); ?>
    </div>
    <?php if ($inplay) : ?>
        <section class="ncp-pane"><header class="ncp-pane-lintel"><h2><?php echo esc_html(NCP_SEO_PAGES['inplay']['label']); ?> <small><span data-count-live><?php echo count($inplay); ?></span> trận đang đá</small></h2><a href="<?php echo esc_url(ncp_url('inplay')); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo ncp_mk_inplay_html(6); ?></div></section>
    <?php endif; ?>
    <?php echo $priced ? ncp_card('Giá cao nhất theo trận', ncp_mk_table(array_slice($priced, 0, 16), ncp_desk_head(), 'ncp_desk_row'), ncp_url('compare')) : ''; ?>
    <div class="ncp-desk">
        <?php echo ncp_card(NCP_SEO_PAGES['trends']['label'], ncp_mk_trends_table(10), ncp_url('trends')); ?>
        <div class="ncp-listfeed"><?php echo ncp_mk_scorers_list(6) . ncp_mk_on_air(5); ?></div>
    </div>
    <div class="ncp-desk">
        <div class="ncp-listfeed"><?php echo ncp_mk_posts('Phân tích mới') . ncp_intro('home'); ?></div>
        <aside class="ncp-listfeed"><?php get_template_part('parts/football-sidebar'); ?></aside>
    </div>
</div>
<?php
get_footer();
