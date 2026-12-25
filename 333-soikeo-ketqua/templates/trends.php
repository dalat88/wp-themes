<?php
defined('ABSPATH') || exit;
$ctx = skkq_ctx();
get_header();
?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top(array(array(SKKQ_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], skkq_seo_text('trends', 'short')); ?>
        <section class="skkq-slab"><?php echo skkq_mk_trends_table(); ?></section>
        <div class="skkq-pressure">
            <?php foreach (skkq_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="skkq-slab"><header class="skkq-slab-masthead"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="skkq-slab-core"><ol class="skkq-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo skkq_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo skkq_intro('trends'); ?>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
