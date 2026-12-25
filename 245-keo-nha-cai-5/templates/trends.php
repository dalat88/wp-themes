<?php
defined('ABSPATH') || exit;
$ctx = kni_ctx();
get_header();
?>
<div class="kni-envelope kni-lattice">
    <div class="kni-roll">
        <?php echo kni_page_top(array(array(KNI_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], kni_seo_text('trends', 'short')); ?>
        <section class="kni-pane"><?php echo kni_mk_trends_table(); ?></section>
        <div class="kni-assault">
            <?php foreach (kni_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="kni-pane"><header class="kni-pane-masthead"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="kni-pane-inner"><ol class="kni-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo kni_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo kni_intro('trends'); ?>
    </div>
    <aside class="kni-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
