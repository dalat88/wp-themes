<?php
defined('ABSPATH') || exit;
?>
<aside class="s140-wing" aria-label="Cột phụ">
    <?php
    echo s140_section('Đọc tiếp', s140_post_grid(s140_posts(5, '', 1), 's140-newslist-slim'));
    dynamic_sidebar('s140-wing');
    ?>
</aside>
