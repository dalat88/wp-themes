<?php
defined('ABSPATH') || exit;
?>
<aside class="s138-edge" aria-label="Cột phụ">
    <?php
    echo s138_section('Đọc tiếp', s138_post_grid(s138_posts(5, '', 1), 's138-stories-slim'));
    dynamic_sidebar('s138-edge');
    ?>
</aside>
