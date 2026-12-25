<?php
defined('ABSPATH') || exit;
?>
<header class="s192-strip">
    <div class="s192-strip-top">
        <?php echo s192_brand(); ?>
        <?php echo s192_menu_button('s192-menubox'); ?>
    </div>
    <div class="s192-strip-body" id="s192-menubox">
        <?php echo s192_search_form('Tìm trong hướng dẫn'); ?>
        <?php echo s192_nav('main', 's192-toc', 'Mục lục tài liệu'); ?>
        <?php echo s192_nav('top', 's192-toc s192-toc-low', 'Liên kết phụ'); ?>
    </div>
</header>
