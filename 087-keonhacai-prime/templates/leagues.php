<?php
defined('ABSPATH') || exit;
$ctx = knpr_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knpr-shellbox">
    <?php echo knpr_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knpr_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knpr-slab"><?php echo knpr_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knpr-compgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (knpr_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knpr-compcard" href="<?php echo esc_url(knpr_league_url($f)); ?>">
                    <?php echo knpr_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knpr_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
