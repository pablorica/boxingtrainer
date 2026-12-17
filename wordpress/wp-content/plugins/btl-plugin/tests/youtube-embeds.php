<?php
// Run with wp eval-file tests/youtube-embeds.php while the updated plugin is active.
if (!function_exists('btl_render_user_html') || !class_exists('WP_HTML_Tag_Processor')) {
    throw new RuntimeException('Updated plugin and WP_HTML_Tag_Processor required.');
}
$valid = ['https://www.youtube.com/embed/hOWMTme20bs', 'https://www.youtube-nocookie.com/embed/hOWMTme20bs'];
$invalid = ['https://evil.example/embed/hOWMTme20bs', 'https://www.youtube.com.evil.example/embed/hOWMTme20bs', 'https://www.youtube.com@evil.example/embed/hOWMTme20bs', 'https://www.youtube.com:443/embed/hOWMTme20bs', 'http://www.youtube.com/embed/hOWMTme20bs', '//www.youtube.com/embed/hOWMTme20bs', 'https://www.youtube.com/watch?v=hOWMTme20bs', 'https://www.youtube.com/embed/hOWMTme20bs?autoplay=1', 'javascript:alert(1)', 'https://www.youtube.com/embed/short'];
foreach (array_merge($valid, $invalid) as $url) {
    $expected = in_array($url, $valid, true);
    $html = btl_render_user_html('<iframe src="' . esc_attr($url) . '" title="Video" srcdoc="bad" onload="bad()"></iframe>');
    $p = new WP_HTML_Tag_Processor($html);
    if (!$p->next_tag('IFRAME') || ($expected ? $p->get_attribute('src') !== $url : $p->get_attribute('src') !== null) || $p->get_attribute('srcdoc') !== null || $p->get_attribute('onload') !== null) {
        throw new RuntimeException('Unexpected sanitisation result for ' . $url);
    }
}
echo "YouTube iframe checks passed.\n";
