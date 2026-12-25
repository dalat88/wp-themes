<?php
defined('ABSPATH') || exit;
$bzba_q = trim(get_search_query(false));
$bzba_type = bzba_search_type();
get_header();
?>
<div class="bzba-envelope bzba-mesh">
    <div class="bzba-newsline">
        <?php echo bzba_page_top(
            array(array('Tìm kiếm')),
            $bzba_q !== '' ? 'Kết quả tìm kiếm: ' . $bzba_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="bzba-probe bzba-so-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="bzba-s-page">Tìm kiếm</label>
            <input type="search" id="bzba-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($bzba_q); ?>">
            <?php if ($bzba_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($bzba_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo bzba_icon('search'); ?></button>
        </form>
        <?php
        if ($bzba_q !== '') {
            echo bzba_search_body($bzba_q, $bzba_type);
        } else {
            echo '<section class="bzba-module">' . bzba_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="bzba-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
