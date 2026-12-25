<?php
defined('ABSPATH') || exit;
$kzhn_q = trim(get_search_query(false));
$kzhn_type = kzhn_search_type();
get_header();
?>
<div class="kzhn-envelope kzhn-mosaic">
    <div class="kzhn-flow">
        <?php echo kzhn_page_top(
            array(array('Tìm kiếm')),
            $kzhn_q !== '' ? 'Kết quả tìm kiếm: ' . $kzhn_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kzhn-quest kzhn-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kzhn-s-page">Tìm kiếm</label>
            <input type="search" id="kzhn-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kzhn_q); ?>">
            <?php if ($kzhn_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kzhn_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kzhn_icon('search'); ?></button>
        </form>
        <?php
        if ($kzhn_q !== '') {
            echo kzhn_search_body($kzhn_q, $kzhn_type);
        } else {
            echo '<section class="kzhn-bay">' . kzhn_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kzhn-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
