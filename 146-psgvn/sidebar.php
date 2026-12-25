<?php
defined('ABSPATH') || exit;
?>
<aside class="s279-edge" aria-label="Cột phụ">
    <?php
    echo s279_section('Đọc tiếp', s279_post_grid(s279_posts(5, '', 1), 's279-newslist-slim'));
    dynamic_sidebar('s279-edge');
    ?>
</aside>
