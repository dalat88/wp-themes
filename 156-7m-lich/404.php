<?php
defined('ABSPATH') || exit;
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <?php svli_page_head('', '', ['Không tìm thấy trang' => '']); ?>
        <h1 class="m7-heading">Không tìm thấy trang</h1>
        <?php svli_empty('Địa chỉ có thể đã thay đổi hoặc không còn tồn tại.', '🔍'); ?>
        <p><a href="<?php echo esc_url(home_url('/')); ?>">Về trang chủ</a></p>
    </div>
</main>
<?php
get_footer();
