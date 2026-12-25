<?php
defined('ABSPATH') || exit;
$ctx = kqb_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kqb-shellbox">
    <?php echo kqb_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kqb_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kqb-shelf"><?php echo kqb_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kqb-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kqb_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kqb-tourneycard" href="<?php echo esc_url(kqb_league_url($f)); ?>">
                    <?php echo kqb_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kqb_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
