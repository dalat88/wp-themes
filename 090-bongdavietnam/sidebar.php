<?php
defined('ABSPATH') || exit;
?>
<aside class="s291-flank" aria-label="Cột phụ">
    <?php
    echo s291_section('Đọc tiếp', s291_post_grid(s291_posts(5, '', 1), 's291-postlist-slim'));
    dynamic_sidebar('s291-flank');
    ?>
</aside>
