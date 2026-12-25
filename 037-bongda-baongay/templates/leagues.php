<?php
defined('ABSPATH') || exit;
$ctx = bzba_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bzba-envelope">
    <?php echo bzba_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bzba_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bzba-module"><?php echo bzba_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bzba-leaguegrid" aria-label="Giải đấu nổi bật">
            <?php foreach (bzba_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bzba-compcard" href="<?php echo esc_url(bzba_league_url($f)); ?>">
                    <?php echo bzba_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bzba_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
