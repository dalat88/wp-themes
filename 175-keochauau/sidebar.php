<?php
defined('ABSPATH') || exit;
?>
<aside class="s226-beside" aria-label="Cột phụ">
    <?php
    echo s226_section('Đọc tiếp', s226_post_grid(s226_posts(5, '', 1), 's226-postlist-slim'));
    dynamic_sidebar('s226-beside');
    ?>
</aside>
