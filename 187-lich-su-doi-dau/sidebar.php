<?php
defined('ABSPATH') || exit;
?>
<aside class="s137-beside" aria-label="Cột phụ">
    <?php
    echo s137_section('Đọc tiếp', s137_post_grid(s137_posts(5, '', 1), 's137-pieces-slim'));
    dynamic_sidebar('s137-beside');
    ?>
</aside>
