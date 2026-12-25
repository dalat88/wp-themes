<?php
defined('ABSPATH') || exit;
$ctx = kql_ctx();
get_header();
?>
<div class="kql-envelope kql-lattice">
    <div class="kql-channel">
        <?php echo kql_page_top(array(array(KQL_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], kql_seo_text('trends', 'short')); ?>
        <section class="kql-slab"><?php echo kql_mk_trends_table(); ?></section>
        <div class="kql-forwardplay">
            <?php foreach (kql_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="kql-slab"><header class="kql-slab-heading"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="kql-slab-middle"><ol class="kql-leaders"><?php foreach ($s['attack'] as $t) : ?><li><?php echo kql_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo kql_intro('trends'); ?>
    </div>
    <aside class="kql-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
