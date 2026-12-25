<?php
defined('ABSPATH') || exit;
?>
<aside class="s238-beside" aria-label="Cột phụ">
    <?php
    echo s238_section('Đọc tiếp', s238_post_grid(s238_posts(5, '', 1), 's238-articles-slim'));
    dynamic_sidebar('s238-beside');
    ?>
</aside>
