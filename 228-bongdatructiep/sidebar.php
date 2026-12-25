<?php
defined('ABSPATH') || exit;
?>
<aside class="s241-flank" aria-label="Cột phụ">
    <?php
    echo s241_section('Đọc tiếp', s241_post_grid(s241_posts(5, '', 1), 's241-pieces-slim'));
    dynamic_sidebar('s241-flank');
    ?>
</aside>
