<?php
defined('ABSPATH') || exit;
$bdkq_q = trim(get_search_query(false));
$bdkq_type = bdkq_search_type();
get_header();
?>
<div class="bdkq-casing bdkq-matrix">
    <div class="bdkq-flow">
        <?php echo bdkq_page_top(
            array(array('Tìm kiếm')),
            $bdkq_q !== '' ? 'Kết quả tìm kiếm: ' . $bdkq_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bdkq-scout bdkq-be-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bdkq-s-page">Tìm kiếm</label>
            <input type="search" id="bdkq-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bdkq_q); ?>">
            <?php if ($bdkq_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bdkq_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bdkq_icon('search'); ?></button>
        </form>
        <?php
        if ($bdkq_q !== '') {
            echo bdkq_search_body($bdkq_q, $bdkq_type);
        } else {
            echo '<section class="bdkq-shelf">' . bdkq_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bdkq-column"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
