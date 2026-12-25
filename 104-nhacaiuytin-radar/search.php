<?php
defined('ABSPATH') || exit;
$utra_q = trim(get_search_query(false));
$utra_type = utra_search_type();
get_header();
?>
<div class="utra-holder utra-mesh">
    <div class="utra-newsline">
        <?php echo utra_page_top(
            array(array('Tìm kiếm')),
            $utra_q !== '' ? 'Kết quả tìm kiếm: ' . $utra_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="utra-searcher utra-when-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="utra-s-page">Tìm kiếm</label>
            <input type="search" id="utra-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($utra_q); ?>">
            <?php if ($utra_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($utra_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo utra_icon('search'); ?></button>
        </form>
        <?php
        if ($utra_q !== '') {
            echo utra_search_body($utra_q, $utra_type);
        } else {
            echo '<section class="utra-block">' . utra_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="utra-lane"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
