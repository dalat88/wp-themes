<?php
defined('ABSPATH') || exit;
$ctx = knli_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knli-container">
    <?php echo knli_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knli_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knli-frame"><?php echo knli_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knli-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (knli_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knli-cupcard" href="<?php echo esc_url(knli_league_url($f)); ?>">
                    <?php echo knli_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knli_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
