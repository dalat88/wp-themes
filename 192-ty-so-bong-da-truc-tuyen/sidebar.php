<?php
defined('ABSPATH') || exit;
?>
<aside class="s102-wing" aria-label="Cột phụ">
    <?php
    echo s102_section('Đọc tiếp', s102_post_grid(s102_posts(5, '', 1), 's102-postlist-slim'));
    dynamic_sidebar('s102-wing');
    ?>
</aside>
