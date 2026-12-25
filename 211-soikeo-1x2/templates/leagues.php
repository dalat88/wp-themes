<?php
defined('ABSPATH') || exit;
$ctx = skmw_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="skmw-shellbox">
    <?php echo skmw_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . skmw_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="skmw-frame"><?php echo skmw_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="skmw-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (skmw_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="skmw-leaguetile" href="<?php echo esc_url(skmw_league_url($f)); ?>">
                    <?php echo skmw_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo skmw_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
