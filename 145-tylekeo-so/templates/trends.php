<?php
defined('ABSPATH') || exit;
$ctx = tls_ctx();
get_header();
?>
<div class="tls-holder tls-layout">
    <div class="tls-listfeed">
        <?php echo tls_page_top(array(array(TLS_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], tls_seo_text('trends', 'short')); ?>
        <section class="tls-tray"><?php echo tls_mk_trends_table(); ?></section>
        <div class="tls-threat">
            <?php foreach (tls_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="tls-tray"><header class="tls-tray-heading"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="tls-tray-bulk"><ol class="tls-frontrunners"><?php foreach ($s['attack'] as $t) : ?><li><?php echo tls_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo tls_intro('trends'); ?>
    </div>
    <aside class="tls-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
