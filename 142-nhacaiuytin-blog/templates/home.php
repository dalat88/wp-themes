<?php
defined('ABSPATH') || exit;
NCB_API::prefetch(array('leagues.json', 'odds/' . ncb_today('Ymd') . '.json', 'odds/' . ncb_today('Ymd', 1) . '.json', 'odds/live.json', 'sidebar.json'));
$rows = ncb_mk_next(48);
$sources = ncb_mk_sources($rows);
$lead = array_merge(ncb_column_posts('tu-kiem-tra', 1), ncb_column_posts('chuyen-canh-giac', 1), ncb_column_posts('doc-bang-gia', 1));
$inplay = ncb_mk_inplay();
$previews = ncb_column_posts('nhan-dinh', 6);
get_header();
?>
<div class="ncb-holder ncb-channel">
    <?php if ($lead) : ?>
        <div class="ncb-frontpage">
            <?php echo ncb_story($lead[0], true); ?>
            <div class="ncb-front-lateral">
                <?php echo implode('', array_map(fn ($p) => ncb_story($p), array_slice($lead, 1))); ?>
                <p class="ncb-stance"><b>18+</b> Tạp chí này không xếp hạng, không giới thiệu và không dẫn link tới nhà cái nào. <a href="<?php echo esc_url(home_url('/chinh-sach-bien-tap/')); ?>">Cách chúng tôi viết bài</a></p>
            </div>
        </div>
    <?php endif; ?>
    <ol class="ncb-reads">
        <?php foreach (NCB_FIRST_READS as [$page, $question]) : ?>
            <li><a href="<?php echo esc_url(home_url('/' . $page . '/')); ?>"><?php echo esc_html($question); ?></a></li>
        <?php endforeach; ?>
    </ol>
    <div class="ncb-columns"><?php echo ncb_column('tu-kiem-tra') . ncb_column('chuyen-canh-giac') . ncb_column('doc-bang-gia'); ?></div>
    <div class="ncb-gridbox">
        <div class="ncb-channel">
            <?php echo $rows ? ncb_card('Bảng giá 48 giờ tới', ncb_mk_table(array_slice($rows, 0, 16), ncb_mk_head(array('Giờ', 'Trận đấu'), array('mw', 'ah', 'ou')), 'ncb_print_row'), ncb_url('odds')) : ''; ?>
            <?php if ($inplay) : ?>
                <section class="ncb-unit"><header class="ncb-unit-heading"><h2><?php echo esc_html(NCB_SEO_PAGES['inplay']['label']); ?> <small><span data-count-live><?php echo count($inplay); ?></span> trận</small></h2><a href="<?php echo esc_url(ncb_url('inplay')); ?>">Xem hết <span aria-hidden="true">→</span></a></header><div data-inplay="5"><?php echo ncb_mk_inplay_html(5); ?></div></section>
            <?php endif; ?>
            <?php if ($previews) : ?>
                <section class="ncb-unit"><header class="ncb-unit-heading"><h2>Nhận định trước trận</h2><a href="<?php echo esc_url(get_category_link(get_category_by_slug('nhan-dinh'))); ?>">Xem tất cả <span aria-hidden="true">→</span></a></header>
                    <ul class="ncb-brief"><?php foreach ($previews as $p) : ?><li><time datetime="<?php echo esc_attr(get_the_date(DATE_ATOM, $p)); ?>"><?php echo esc_html(get_the_date('d/m', $p)); ?></time><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html(get_the_title($p)); ?></a></li><?php endforeach; ?></ul>
                </section>
            <?php endif; ?>
            <?php echo ncb_intro('home'); ?>
        </div>
        <aside class="ncb-stackcol">
            <?php if ($sources) : ?>
                <section class="ncb-unit">
                    <header class="ncb-unit-heading"><h2>Biên của các nguồn giá</h2><a href="<?php echo esc_url(ncb_url('compare')); ?>">Từng trận <span aria-hidden="true">→</span></a></header>
                    <dl class="ncb-margins"><?php foreach ($sources as $book => $s) : ?><div style="--ncb-v:<?php echo (int) round(min(100, $s['margin'] * 7)); ?>%"><dt><?php echo esc_html($book); ?> <small><?php echo (int) $s['n']; ?> trận</small></dt><dd><?php echo esc_html(number_format($s['margin'], 1, ',', '')); ?>%</dd></div><?php endforeach; ?></dl>
                    <p class="ncb-pricelist-note">Biên là phần chênh nằm trong giá. Biên thấp không có nghĩa là nơi đó an toàn.</p>
                </section>
            <?php endif; ?>
            <?php echo ncb_card(NCB_SEO_PAGES['moves']['label'], ncb_mk_moves_list(array_slice(ncb_mk_moves(ncb_mk_followed($rows)), 0, 6)), ncb_url('moves')); ?>
            <?php get_template_part('parts/football-sidebar'); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
