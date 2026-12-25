<?php
defined('ABSPATH') || exit;
$ctx = knbd_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knbd-envelope">
    <?php echo knbd_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knbd_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knbd-module"><?php echo knbd_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knbd-compgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (knbd_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knbd-compcard" href="<?php echo esc_url(knbd_league_url($f)); ?>">
                    <?php echo knbd_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knbd_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
