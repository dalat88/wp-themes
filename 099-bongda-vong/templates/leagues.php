<?php
defined('ABSPATH') || exit;
$ctx = bzvo_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bzvo-envelope">
    <?php echo bzvo_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bzvo_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bzvo-sheet"><?php echo bzvo_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bzvo-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bzvo_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bzvo-cupcard" href="<?php echo esc_url(bzvo_league_url($f)); ?>">
                    <?php echo bzvo_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bzvo_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
