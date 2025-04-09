<?php
$userAgent = $_SERVER['HTTP_USER_AGENT'];

echo "User-Agent: " . $userAgent . "<br>";

// Detecteer de browser
if (strpos($userAgent, 'Chrome') !== false) {
    echo "Browser: Google Chrome<br>";
} elseif (strpos($userAgent, 'Firefox') !== false) {
    echo "Browser: Mozilla Firefox<br>";
} elseif (strpos($userAgent, 'Safari') !== false) {
    echo "Browser: Safari<br>";
} elseif (strpos($userAgent, 'Edge') !== false) {
    echo "Browser: Microsoft Edge<br>";
} elseif (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) {
    echo "Browser: Internet Explorer<br>";
} else {
    echo "Browser: Onbekend<br>";
}

// Detecteer het besturingssysteem
if (strpos($userAgent, 'Windows NT') !== false) {
    echo "Besturingssysteem: Windows<br>";
} elseif (strpos($userAgent, 'Mac OS X') !== false) {
    echo "Besturingssysteem: Mac OS<br>";
} elseif (strpos($userAgent, 'Linux') !== false) {
    echo "Besturingssysteem: Linux<br>";
} elseif (strpos($userAgent, 'Android') !== false) {
    echo "Besturingssysteem: Android<br>";
} elseif (strpos($userAgent, 'iPhone') !== false) {
    echo "Besturingssysteem: iOS (iPhone)<br>";
} else {
    echo "Besturingssysteem: Onbekend<br>";
}
?>
