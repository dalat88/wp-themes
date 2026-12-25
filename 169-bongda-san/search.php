<?php
defined('ABSPATH') || exit;
$bzsa_q = trim(get_search_query(false));
$bzsa_type = bzsa_search_type();
get_header();
?>
<div class="bzsa-envelope bzsa-layout">
    <div class="bzsa-flow">
        <?php echo bzsa_page_top(
            array(array('Tìm kiếm')),
            $bzsa_q !== '' ? 'Kết quả tìm kiếm: ' . $bzsa_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bzsa-scan bzsa-st-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bzsa-s-page">Tìm kiếm</label>
            <input type="search" id="bzsa-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bzsa_q); ?>">
            <?php if ($bzsa_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bzsa_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bzsa_icon('search'); ?></button>
        </form>
        <?php
        if ($bzsa_q !== '') {
            echo bzsa_search_body($bzsa_q, $bzsa_type);
        } else {
            echo '<section class="bzsa-block">' . bzsa_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bzsa-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
