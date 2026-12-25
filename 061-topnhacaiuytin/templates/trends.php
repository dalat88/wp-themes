<?php
defined('ABSPATH') || exit;
$ctx = tnu_ctx();
get_header();
?>
<div class="tnu-container tnu-matrix">
    <div class="tnu-flow">
        <?php echo tnu_page_top(array(array(TNU_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], tnu_seo_text('trends', 'short')); ?>
        <section class="tnu-shelf"><?php echo tnu_mk_trends_table(); ?></section>
        <div class="tnu-assault">
            <?php foreach (tnu_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="tnu-shelf"><header class="tnu-shelf-toprow"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="tnu-shelf-core"><ol class="tnu-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo tnu_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo tnu_intro('trends'); ?>
    </div>
    <aside class="tnu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
