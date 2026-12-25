<?php
defined('ABSPATH') || exit;
?>
<aside class="s220-edge" aria-label="Cột phụ">
    <?php
    echo s220_section('Đọc tiếp', s220_post_grid(s220_posts(5, '', 1), 's220-newslist-slim'));
    dynamic_sidebar('s220-edge');
    ?>
</aside>
