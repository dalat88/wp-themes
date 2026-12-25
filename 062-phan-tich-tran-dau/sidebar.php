<?php
defined('ABSPATH') || exit;
?>
<aside class="s134-beside" aria-label="Cột phụ">
    <?php
    echo s134_section('Đọc tiếp', s134_post_grid(s134_posts(5, '', 1), 's134-stories-slim'));
    dynamic_sidebar('s134-beside');
    ?>
</aside>
