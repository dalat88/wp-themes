<?php
defined('ABSPATH') || exit;
$ctx = knp_ctx();
get_header();
?>
<div class="knp-holder knp-lattice">
    <div class="knp-newsline">
        <?php echo knp_page_top(array(array(KNP_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], knp_seo_text('trends', 'short')); ?>
        <section class="knp-section"><?php echo knp_mk_trends_table(); ?></section>
        <div class="knp-assault">
            <?php foreach (knp_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="knp-section"><header class="knp-section-capline"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="knp-section-content"><ol class="knp-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo knp_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo knp_intro('trends'); ?>
    </div>
    <aside class="knp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
