<?php
defined('ABSPATH') || exit;
$ctx = tnu_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="tnu-container">
    <?php echo tnu_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . tnu_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="tnu-shelf"><?php echo tnu_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="tnu-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (tnu_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="tnu-leaguetile" href="<?php echo esc_url(tnu_league_url($f)); ?>">
                    <?php echo tnu_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo tnu_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
