<?php
defined('ABSPATH') || exit;
$ctx = xlc_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="xlc-casing">
    <?php echo xlc_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . xlc_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="xlc-compartment"><?php echo xlc_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="xlc-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (xlc_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="xlc-divisioncard" href="<?php echo esc_url(xlc_league_url($f)); ?>">
                    <?php echo xlc_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo xlc_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
