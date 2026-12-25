<?php
defined('ABSPATH') || exit;
?>
<aside class="s296-sidepart" aria-label="Cột phụ">
    <?php
    echo s296_section('Đọc tiếp', s296_post_grid(s296_posts(5, '', 1), 's296-newslist-slim'));
    dynamic_sidebar('s296-sidepart');
    ?>
</aside>
