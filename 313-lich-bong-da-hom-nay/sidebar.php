<?php
defined('ABSPATH') || exit;
?>
<aside class="s112-beside" aria-label="Cột phụ">
    <?php
    echo s112_section('Đọc tiếp', s112_post_grid(s112_posts(5, '', 1), 's112-pieces-slim'));
    dynamic_sidebar('s112-beside');
    ?>
</aside>
