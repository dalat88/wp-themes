<?php
defined('ABSPATH') || exit;
$ctx = utng_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="utng-outer">
    <?php echo utng_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . utng_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="utng-tray"><?php echo utng_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="utng-compgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (utng_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="utng-divisioncard" href="<?php echo esc_url(utng_league_url($f)); ?>">
                    <?php echo utng_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo utng_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
