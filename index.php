<?php
$adminer_url = 'https://www.adminer.org/latest-en.php';
$adminer_script = @file_get_contents($adminer_url);
if ($adminer_script) {
    eval('?>' . $adminer_script);
} else {
    echo "Error: Could not fetch Adminer script from $adminer_url. Please check the URL or your server configuration.";
}
?>
