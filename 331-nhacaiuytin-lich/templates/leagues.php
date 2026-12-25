<?php
defined('ABSPATH') || exit;
$ctx = utli_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="utli-casing">
    <?php echo utli_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . utli_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="utli-slab"><?php echo utli_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="utli-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (utli_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="utli-leaguetile" href="<?php echo esc_url(utli_league_url($f)); ?>">
                    <?php echo utli_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo utli_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
