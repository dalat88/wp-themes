<?php
defined('ABSPATH') || exit;
?>
<aside class="s218-beside" aria-label="Cột phụ">
    <?php
    echo s218_section('Đọc tiếp', s218_post_grid(s218_posts(5, '', 1), 's218-articles-slim'));
    dynamic_sidebar('s218-beside');
    ?>
</aside>
