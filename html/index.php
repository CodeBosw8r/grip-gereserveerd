<?php
// send 404 header for non-ip-only requests
if ((ip2long($_SERVER['HTTP_HOST']) === false) && (!$_SERVER['HTTPS'])) header('HTTP/1.0 404 Not Found');

$serverName = $_SERVER['HTTP_HOST'];
if (strpos($serverName, ':') !== false) $serverName = substr($serverName, 0, strpos($serverName, ':'));
?>
<!doctype html>
<html lang="nl">

<head>
    <title><?php echo $serverName; ?> is gereserveerd</title>
    <meta name="description" content="<?php echo $serverName; ?> is gereserveerd">
    <meta name="author" content="Grip Online">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="/images/favicon.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/favicon-192x192.png">
    <link rel="apple-touch-icon" type="image/png" sizes="180x180" href="/images/apple-touch-icon-180x180.png">
    <link rel="home" href="/" title="Homepage">
    <link rel="stylesheet" type="text/css" href="/css/grip.css" media="screen, tv, projection, print">
</head>

<body>

    <div class="wrapper">
        <h1>
            <?php echo $serverName; ?> is gereserveerd
        </h1>
        <p>
            <a href="https://www.grip.nl/" title="Grip Online"><img class="logo--grip" src="/images/logo.svg" width="117" height="128" alt="Grip Online" title="Grip Online"></a>
        </p>
        <p>
            Zie <a href="https://www.grip.nl/" title="Grip Online">https://www.grip.nl/</a> voor meer informatie en het laatste nieuws.<br />
        </p>
        <p>
            Papeweg 1<br />
            2245 AD Wassenaar<br />
            Nederland<br />
            <br />
            <a href="mailto:info@grip.nl" title="info@grip.nl">info@grip.nl</a><br />
            <a href="https://www.grip.nl/" title="Grip Online">https://www.grip.nl</a><br />
            <br />
            Tel: +31 (0)70 517 11 30<br />
        </p>
        <p class="fineprint">
            Grip Online is een handelsnaam van Grip MultiMedia BV<br />
        </p>
    </div>

</body>

</html>