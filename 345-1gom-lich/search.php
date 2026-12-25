<?php
defined('ABSPATH') || exit;
$goli_q = trim(get_search_query(false));
$goli_type = goli_search_type();
get_header();
?>
<div class="goli-container goli-gridbox">
    <div class="goli-flow">
        <?php echo goli_page_top(
            array(array('Tìm kiếm')),
            $goli_q !== '' ? 'Kết quả tìm kiếm: ' . $goli_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="goli-scout goli-when-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="goli-s-page">Tìm kiếm</label>
            <input type="search" id="goli-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($goli_q); ?>">
            <?php if ($goli_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($goli_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo goli_icon('search'); ?></button>
        </form>
        <?php
        if ($goli_q !== '') {
            echo goli_search_body($goli_q, $goli_type);
        } else {
            echo '<section class="goli-block">' . goli_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="goli-pillar"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
