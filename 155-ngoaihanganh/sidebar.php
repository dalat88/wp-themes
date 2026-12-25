<?php
defined('ABSPATH') || exit;
?>
<aside class="s261-sidepart" aria-label="Cột phụ">
    <?php
    echo s261_section('Đọc tiếp', s261_post_grid(s261_posts(5, '', 1), 's261-postlist-slim'));
    dynamic_sidebar('s261-sidepart');
    ?>
</aside>
