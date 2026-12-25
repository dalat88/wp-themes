<?php
defined('ABSPATH') || exit;
?>
<aside class="s243-wing" aria-label="Cột phụ">
    <?php
    echo s243_section('Đọc tiếp', s243_post_grid(s243_posts(5, '', 1), 's243-newslist-slim'));
    dynamic_sidebar('s243-wing');
    ?>
</aside>
