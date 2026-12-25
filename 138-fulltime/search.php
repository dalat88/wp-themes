<?php
defined('ABSPATH') || exit;
$ft_q = trim(get_search_query(false));
$ft_type = ft_search_type();
get_header();
?>
<div class="ft-casing ft-mesh">
    <div class="ft-listfeed">
        <?php echo ft_page_top(
            array(array('Tìm kiếm')),
            $ft_q !== '' ? 'Kết quả tìm kiếm: ' . $ft_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="ft-trace ft-may-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="ft-s-page">Tìm kiếm</label>
            <input type="search" id="ft-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($ft_q); ?>">
            <?php if ($ft_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($ft_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo ft_icon('search'); ?></button>
        </form>
        <?php
        if ($ft_q !== '') {
            echo ft_search_body($ft_q, $ft_type);
        } else {
            echo '<section class="ft-sheet">' . ft_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="ft-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
