<style>
    .responsive-video {
        position: relative;
        padding-bottom: 56.25%; /* 16:9 ratio */
        padding-top: 30px;
        height: 0;
        overflow: hidden;
        max-width: 100%;
        margin-bottom: 30px;
    }

    .responsive-video iframe,
    .responsive-video object,
    .responsive-video embed {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
</style>

<h2>Documentation</h2>
<p>Please refer to our latest documentation at <a href="http://seoraket.com/documentation/" target="_blank">http://seoraket.com/documentation/</a></p>
<hr>

<h2>Video tutorial</h2>
<div class="responsive-video">
    <?php
    global $wp_embed;
    echo $wp_embed->run_shortcode('[embed]https://www.youtube.com/watch?v=-uE4WxFX5XY[/embed]');
    ?>
</div>
<hr>

<h2>Spintax manual</h2>
<div class="responsive-video">
    <?php
    echo $wp_embed->run_shortcode('[embed]https://www.youtube.com/watch?v=-uE4WxFX5XY[/embed]');
    ?>
</div>
