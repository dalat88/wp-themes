<?php
defined('ABSPATH') || exit;
$ctx = utlv_ctx();
get_header();
?>
<div class="utlv-container utlv-mosaic">
    <div class="utlv-flow">
        <?php echo utlv_page_top(array(array(UTLV_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], utlv_seo_text('trends', 'short')); ?>
        <section class="utlv-unit"><?php echo utlv_mk_trends_table(); ?></section>
        <div class="utlv-offence">
            <?php foreach (utlv_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="utlv-unit"><header class="utlv-unit-header"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="utlv-unit-core"><ol class="utlv-leaders"><?php foreach ($s['attack'] as $t) : ?><li><?php echo utlv_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo utlv_intro('trends'); ?>
    </div>
    <aside class="utlv-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
