<?php
defined('ABSPATH') || exit;
?>
<aside class="s283-lateral" aria-label="Cột phụ">
    <?php
    echo s283_section('Đọc tiếp', s283_post_grid(s283_posts(5, '', 1), 's283-writings-slim'));
    dynamic_sidebar('s283-lateral');
    ?>
</aside>
