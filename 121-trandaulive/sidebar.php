<?php
defined('ABSPATH') || exit;
?>
<aside class="s249-flank" aria-label="Cột phụ">
    <?php
    echo s249_section('Đọc tiếp', s249_post_grid(s249_posts(5, '', 1), 's249-pieces-slim'));
    dynamic_sidebar('s249-flank');
    ?>
</aside>
