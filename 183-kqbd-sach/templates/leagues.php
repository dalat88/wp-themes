<?php
defined('ABSPATH') || exit;
$ctx = kzsa_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kzsa-envelope">
    <?php echo kzsa_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kzsa_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kzsa-block"><?php echo kzsa_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kzsa-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kzsa_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kzsa-leaguebox" href="<?php echo esc_url(kzsa_league_url($f)); ?>">
                    <?php echo kzsa_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kzsa_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
