<?php
defined('ABSPATH') || exit;
$gokq_q = trim(get_search_query(false));
$gokq_type = gokq_search_type();
get_header();
?>
<div class="gokq-casing gokq-layout">
    <div class="gokq-flow">
        <?php echo gokq_page_top(
            array(array('Tìm kiếm')),
            $gokq_q !== '' ? 'Kết quả tìm kiếm: ' . $gokq_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="gokq-scout gokq-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="gokq-s-page">Tìm kiếm</label>
            <input type="search" id="gokq-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($gokq_q); ?>">
            <?php if ($gokq_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($gokq_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo gokq_icon('search'); ?></button>
        </form>
        <?php
        if ($gokq_q !== '') {
            echo gokq_search_body($gokq_q, $gokq_type);
        } else {
            echo '<section class="gokq-bay">' . gokq_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="gokq-colbox"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
