<?php
defined('ABSPATH') || exit;
?>
<aside class="s171-beside" aria-label="Cột phụ">
    <?php
    echo s171_section('Đọc tiếp', s171_post_grid(s171_posts(5, '', 1), 's171-articles-slim'));
    dynamic_sidebar('s171-beside');
    ?>
</aside>
