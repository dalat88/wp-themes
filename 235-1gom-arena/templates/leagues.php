<?php
defined('ABSPATH') || exit;
$ctx = goar_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="goar-holder">
    <?php echo goar_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . goar_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="goar-shelf"><?php echo goar_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="goar-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (goar_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="goar-cupcard" href="<?php echo esc_url(goar_league_url($f)); ?>">
                    <?php echo goar_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo goar_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
