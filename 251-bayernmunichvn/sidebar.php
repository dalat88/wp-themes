<?php
defined('ABSPATH') || exit;
?>
<aside class="s278-lateral" aria-label="Cột phụ">
    <?php
    echo s278_section('Đọc tiếp', s278_post_grid(s278_posts(5, '', 1), 's278-newslist-slim'));
    dynamic_sidebar('s278-lateral');
    ?>
</aside>
