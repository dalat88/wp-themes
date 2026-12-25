<?php
defined('ABSPATH') || exit;
$ctx = utdc_ctx();
get_header();
?>
<div class="utdc-holder utdc-layout">
    <div class="utdc-flow">
        <?php echo utdc_page_top(array(array(UTDC_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], utdc_seo_text('trends', 'short')); ?>
        <section class="utdc-module"><?php echo utdc_mk_trends_table(); ?></section>
        <div class="utdc-assault">
            <?php foreach (utdc_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="utdc-module"><header class="utdc-module-caption"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="utdc-module-middle"><ol class="utdc-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo utdc_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo utdc_intro('trends'); ?>
    </div>
    <aside class="utdc-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
