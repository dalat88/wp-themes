<?php
defined('ABSPATH') || exit;
$ctx = knl_ctx();
get_header();
?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top(array(array(KNL_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], knl_seo_text('trends', 'short')); ?>
        <section class="knl-unit"><?php echo knl_mk_trends_table(); ?></section>
        <div class="knl-forwardplay">
            <?php foreach (knl_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="knl-unit"><header class="knl-unit-heading"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="knl-unit-content"><ol class="knl-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo knl_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo knl_intro('trends'); ?>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
