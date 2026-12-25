<?php
defined('ABSPATH') || exit;
$ctx = utgd_ctx();
get_header();
?>
<div class="utgd-container utgd-mesh">
    <div class="utgd-flow">
        <?php echo utgd_page_top(array(array(UTGD_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], utgd_seo_text('trends', 'short')); ?>
        <section class="utgd-slab"><?php echo utgd_mk_trends_table(); ?></section>
        <div class="utgd-pressure">
            <?php foreach (utgd_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="utgd-slab"><header class="utgd-slab-capline"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="utgd-slab-middle"><ol class="utgd-topset"><?php foreach ($s['attack'] as $t) : ?><li><?php echo utgd_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo utgd_intro('trends'); ?>
    </div>
    <aside class="utgd-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
