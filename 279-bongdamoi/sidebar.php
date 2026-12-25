<?php
defined('ABSPATH') || exit;
?>
<aside class="s252-beside" aria-label="Cột phụ">
    <?php
    echo s252_section('Đọc tiếp', s252_post_grid(s252_posts(5, '', 1), 's252-pieces-slim'));
    dynamic_sidebar('s252-beside');
    ?>
</aside>
