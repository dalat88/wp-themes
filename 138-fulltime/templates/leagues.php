<?php
defined('ABSPATH') || exit;
$ctx = ft_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="ft-casing">
    <?php echo ft_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . ft_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="ft-sheet"><?php echo ft_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="ft-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (ft_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="ft-leaguebox" href="<?php echo esc_url(ft_league_url($f)); ?>">
                    <?php echo ft_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo ft_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
