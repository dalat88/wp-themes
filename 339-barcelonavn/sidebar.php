<?php
defined('ABSPATH') || exit;
?>
<aside class="s277-flank" aria-label="Cột phụ">
    <?php
    echo s277_section('Đọc tiếp', s277_post_grid(s277_posts(5, '', 1), 's277-postlist-slim'));
    dynamic_sidebar('s277-flank');
    ?>
</aside>
