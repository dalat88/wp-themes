<?php
defined('ABSPATH') || exit;
$ctx = skdc_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="skdc-outer">
    <?php echo skdc_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . skdc_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="skdc-compartment"><?php echo skdc_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="skdc-compgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (skdc_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="skdc-divisioncard" href="<?php echo esc_url(skdc_league_url($f)); ?>">
                    <?php echo skdc_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo skdc_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
