<?php
defined('ABSPATH') || exit;
$ctx = utli_ctx();
get_header();
?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php echo utli_page_top(array(array(UTLI_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], utli_seo_text('trends', 'short')); ?>
        <section class="utli-slab"><?php echo utli_mk_trends_table(); ?></section>
        <div class="utli-forwardplay">
            <?php foreach (utli_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="utli-slab"><header class="utli-slab-frontline"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="utli-slab-core"><ol class="utli-topset"><?php foreach ($s['attack'] as $t) : ?><li><?php echo utli_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo utli_intro('trends'); ?>
    </div>
    <aside class="utli-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
