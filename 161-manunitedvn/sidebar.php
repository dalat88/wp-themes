<?php
defined('ABSPATH') || exit;
?>
<aside class="s271-flank" aria-label="Cột phụ">
    <?php
    echo s271_section('Đọc tiếp', s271_post_grid(s271_posts(5, '', 1), 's271-postlist-slim'));
    dynamic_sidebar('s271-flank');
    ?>
</aside>
