<?php
defined('ABSPATH') || exit;
$ctx = tll_ctx();
get_header();
?>
<div class="tll-holder tll-mesh">
    <div class="tll-listfeed">
        <?php echo tll_page_top(array(array(TLL_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], tll_seo_text('trends', 'short')); ?>
        <section class="tll-slab"><?php echo tll_mk_trends_table(); ?></section>
        <div class="tll-offence">
            <?php foreach (tll_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="tll-slab"><header class="tll-slab-upperbar"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="tll-slab-middle"><ol class="tll-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo tll_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo tll_intro('trends'); ?>
    </div>
    <aside class="tll-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
