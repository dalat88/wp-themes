<?php
defined('ABSPATH') || exit;
$ctx = mcn_ctx();
get_header();
?>
<div class="mcn-envelope mcn-mosaic">
    <div class="mcn-listfeed">
        <?php echo mcn_page_top(array(array(MCN_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], mcn_seo_text('trends', 'short')); ?>
        <section class="mcn-frame"><?php echo mcn_mk_trends_table(); ?></section>
        <div class="mcn-pressure">
            <?php foreach (mcn_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="mcn-frame"><header class="mcn-frame-capline"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="mcn-frame-bulk"><ol class="mcn-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo mcn_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo mcn_intro('trends'); ?>
    </div>
    <aside class="mcn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
