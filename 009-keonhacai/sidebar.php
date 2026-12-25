<?php
defined('ABSPATH') || exit;
?>
<aside class="s222-flank" aria-label="Cột phụ">
    <?php
    echo s222_section('Đọc tiếp', s222_post_grid(s222_posts(5, '', 1), 's222-pieces-slim'));
    dynamic_sidebar('s222-flank');
    ?>
</aside>
