<?php
defined('ABSPATH') || exit;
$tsk_q = trim(get_search_query(false));
$tsk_type = tsk_search_type();
get_header();
?>
<div class="tsk-outer tsk-gridbox">
    <div class="tsk-roll">
        <?php echo tsk_page_top(
            array(array('Tìm kiếm')),
            $tsk_q !== '' ? 'Kết quả tìm kiếm: ' . $tsk_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="tsk-scan tsk-as-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="tsk-s-page">Tìm kiếm</label>
            <input type="search" id="tsk-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($tsk_q); ?>">
            <?php if ($tsk_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($tsk_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo tsk_icon('search'); ?></button>
        </form>
        <?php
        if ($tsk_q !== '') {
            echo tsk_search_body($tsk_q, $tsk_type);
        } else {
            echo '<section class="tsk-bay">' . tsk_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="tsk-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
