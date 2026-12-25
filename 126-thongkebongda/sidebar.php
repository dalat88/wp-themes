<?php
defined('ABSPATH') || exit;
?>
<aside class="s281-beside" aria-label="Cột phụ">
    <?php
    echo s281_section('Đọc tiếp', s281_post_grid(s281_posts(5, '', 1), 's281-articles-slim'));
    dynamic_sidebar('s281-beside');
    ?>
</aside>
