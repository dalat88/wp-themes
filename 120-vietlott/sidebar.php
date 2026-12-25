<?php
defined('ABSPATH') || exit;
?>
<aside class="s160-sidepart" aria-label="Cột phụ">
    <?php
    echo s160_section('Đọc tiếp', s160_post_grid(s160_posts(5, '', 1), 's160-writings-slim'));
    dynamic_sidebar('s160-sidepart');
    ?>
</aside>
