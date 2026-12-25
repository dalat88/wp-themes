<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bdp-holder">
    <?php echo bdp_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bdp_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bdp-compartment"><?php echo bdp_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bdp-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (bdp_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bdp-cupcard" href="<?php echo esc_url(bdp_league_url($f)); ?>">
                    <?php echo bdp_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bdp_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
