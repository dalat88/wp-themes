<?php
defined('ABSPATH') || exit;
$tsh_q = trim(get_search_query(false));
$tsh_type = tsh_search_type();
get_header();
?>
<div class="tsh-holder tsh-matrix">
    <div class="tsh-roll">
        <?php echo tsh_page_top(
            array(array('Tìm kiếm')),
            $tsh_q !== '' ? 'Kết quả tìm kiếm: ' . $tsh_q : 'Tìm kiếm',
            'Tìm đội bóng, giải đấu hoặc bài viết. Lọc theo lịch thi đấu, kết quả, tỷ lệ kèo, giải đấu, bảng xếp hạng và bài viết.'
        ); ?>
        <form class="tsh-searcher tsh-at-page" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
            <label class="screen-reader-text" for="tsh-s-page">Tìm kiếm</label>
            <input type="search" id="tsh-s-page" name="s" placeholder="Tên đội, giải đấu… (không cần dấu)" value="<?php echo esc_attr($tsh_q); ?>">
            <?php if ($tsh_type !== 'tat-ca') : ?><input type="hidden" name="loai" value="<?php echo esc_attr($tsh_type); ?>"><?php endif; ?>
            <button type="submit" aria-label="Tìm kiếm"><?php echo tsh_icon('search'); ?></button>
        </form>
        <?php
        if ($tsh_q !== '') {
            echo tsh_search_body($tsh_q, $tsh_type);
        } else {
            echo '<section class="tsh-compartment">' . tsh_empty('Nhập tên đội bóng hoặc giải đấu để bắt đầu tìm kiếm.') . '</section>';
        }
        ?>
    </div>
    <aside class="tsh-stackcol"><?php get_template_part('parts/blog-aside', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
