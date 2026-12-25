<?php
defined('ABSPATH') || exit;
$kzsa_q = trim(get_search_query(false));
$kzsa_type = kzsa_search_type();
get_header();
?>
<div class="kzsa-envelope kzsa-lattice">
    <div class="kzsa-listfeed">
        <?php echo kzsa_page_top(
            array(array('Tìm kiếm')),
            $kzsa_q !== '' ? 'Kết quả tìm kiếm: ' . $kzsa_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="kzsa-trace kzsa-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="kzsa-s-page">Tìm kiếm</label>
            <input type="search" id="kzsa-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($kzsa_q); ?>">
            <?php if ($kzsa_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($kzsa_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo kzsa_icon('search'); ?></button>
        </form>
        <?php
        if ($kzsa_q !== '') {
            echo kzsa_search_body($kzsa_q, $kzsa_type);
        } else {
            echo '<section class="kzsa-block">' . kzsa_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="kzsa-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
