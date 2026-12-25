<?php
defined('ABSPATH') || exit;
$ctx = bdli_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bdli-shellbox">
    <?php echo bdli_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bdli_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bdli-sheet"><?php echo bdli_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bdli-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (bdli_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bdli-divisioncard" href="<?php echo esc_url(bdli_league_url($f)); ?>">
                    <?php echo bdli_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bdli_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
