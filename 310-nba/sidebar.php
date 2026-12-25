<?php
defined('ABSPATH') || exit;
?>
<aside class="s172-flank" aria-label="Cột phụ">
    <?php
    echo s172_section('Đọc tiếp', s172_post_grid(s172_posts(5, '', 1), 's172-pieces-slim'));
    dynamic_sidebar('s172-flank');
    ?>
</aside>
