<?php
defined('ABSPATH') || exit;
?>
<aside class="s234-beside" aria-label="Cột phụ">
    <?php
    echo s234_section('Đọc tiếp', s234_post_grid(s234_posts(5, '', 1), 's234-writings-slim'));
    dynamic_sidebar('s234-beside');
    ?>
</aside>
