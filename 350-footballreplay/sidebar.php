<?php
defined('ABSPATH') || exit;
?>
<aside class="s250-wing" aria-label="Cột phụ">
    <?php
    echo s250_section('Đọc tiếp', s250_post_grid(s250_posts(5, '', 1), 's250-postlist-slim'));
    dynamic_sidebar('s250-wing');
    ?>
</aside>
