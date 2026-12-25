<?php
defined('ABSPATH') || exit;
?>
<aside class="s242-flank" aria-label="Cột phụ">
    <?php
    echo s242_section('Đọc tiếp', s242_post_grid(s242_posts(5, '', 1), 's242-newslist-slim'));
    dynamic_sidebar('s242-flank');
    ?>
</aside>
