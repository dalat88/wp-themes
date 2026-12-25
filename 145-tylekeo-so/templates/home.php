<?php
defined('ABSPATH') || exit;
TLS_API::prefetch(array('leagues.json', 'odds/' . tls_today('Ymd') . '.json', 'odds/' . tls_today('Ymd', 1) . '.json', 'odds/live.json', 'sidebar.json'));
$rows = tls_mk_next(48);
$sample = array_values(array_filter($rows, fn ($m) => tls_outcomes($m['odds']['mw'] ?? array(), false)))[0] ?? null;
$groups = array();
foreach (array_slice($rows, 0, 22) as $m) {
    $groups[$m['league']][] = $m;
}
$inplay = tls_mk_inplay();
get_header();
?>
<div class="tls-holder tls-listfeed">
    <?php if ($sample) : ?>
        <section class="tls-lesson">
            <header><h2>Từ giá ra phần trăm</h2><p><a href="<?php echo esc_url(tls_match_url($sample)); ?>"><?php echo esc_html($sample['home']['name'] . ' – ' . $sample['away']['name']); ?></a>, <?php echo esc_html(tls_time($sample['ts'], 'H:i d/m')); ?>. Phần trăm chỉ là cách đọc khác của giá, không phải dự đoán.</p></header>
            <?php echo tls_worked_example($sample); ?>
        </section>
    <?php endif; ?>
    <div class="tls-layout">
        <div class="tls-listfeed">
            <section class="tls-tray tls-listing">
                <header class="tls-tray-heading"><h2>Các trận 48 giờ tới <small>đơn vị: %, đã bỏ biên</small></h2><a href="<?php echo esc_url(tls_url('odds')); ?>">Theo ngày <span aria-hidden="true">→</span></a></header>
                <?php echo $groups ? implode('', array_map(fn ($list) => tls_meters($list[0]['league_rec'], $list), $groups)) : tls_empty('Chưa có tỷ lệ cho 48 giờ tới.'); ?>
            </section>
            <?php if ($inplay) : ?>
                <section class="tls-tray"><header class="tls-tray-heading"><h2><?php echo esc_html(TLS_SEO_PAGES['inplay']['label']); ?> <small><span data-count-live><?php echo count($inplay); ?></span> trận đang đá</small></h2><a href="<?php echo esc_url(tls_url('inplay')); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="6"><?php echo tls_mk_inplay_html(6); ?></div></section>
            <?php endif; ?>
            <?php echo tls_card(TLS_SEO_PAGES['trends']['label'], tls_mk_trends_table(10), tls_url('trends')); ?>
            <?php echo tls_mk_posts('Đọc số'); ?>
            <?php echo tls_intro('home'); ?>
        </div>
        <aside class="tls-stackcol">
            <?php echo tls_card(TLS_SEO_PAGES['moves']['label'], tls_mk_moves_list(array_slice(tls_mk_moves(tls_mk_followed($rows)), 0, 8)), tls_url('moves')); ?>
            <?php get_template_part('parts/football-sidebar'); ?>
            <?php echo tls_mk_scorers_list(6); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
