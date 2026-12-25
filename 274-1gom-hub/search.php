<?php
defined('ABSPATH') || exit;
$gohu_q = trim(get_search_query(false));
$gohu_type = gohu_search_type();
get_header();
?>
<div class="gohu-casing gohu-matrix">
    <div class="gohu-newsline">
        <?php echo gohu_page_top(
            array(array('Tìm kiếm')),
            $gohu_q !== '' ? 'Kết quả tìm kiếm: ' . $gohu_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="gohu-quest gohu-has-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="gohu-s-page">Tìm kiếm</label>
            <input type="search" id="gohu-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($gohu_q); ?>">
            <?php if ($gohu_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($gohu_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo gohu_icon('search'); ?></button>
        </form>
        <?php
        if ($gohu_q !== '') {
            echo gohu_search_body($gohu_q, $gohu_type);
        } else {
            echo '<section class="gohu-unit">' . gohu_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="gohu-vertical"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
