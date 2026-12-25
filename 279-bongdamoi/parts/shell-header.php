<?php
defined('ABSPATH') || exit;
?>
<header class="s252-flank">
    <div class="s252-flank-bar">
        <?php echo s252_brand(); ?>
        <?php echo s252_menu_button('s252-commands'); ?>
    </div>
    <div class="s252-flank-body" id="s252-commands">
        <a class="s252-flank-home" href="<?php echo esc_url(home_url('/')); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>><?php echo s252_icon('mail', 20); ?>Hộp tin mới</a>
        <?php echo s252_nav('main', 's252-flank-nav', 'Menu chính'); ?>
        <?php echo s252_nav('top', 's252-flank-top', 'Liên kết phụ'); ?>
        <?php echo s252_search_form('Tìm trong bài viết'); ?>
    </div>
</header>
