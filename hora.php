<?php
date_default_timezone_set('Australia/Perth'); // Puedes cambiar a Australia/Sydney para probar
echo "PHP Time: " . date('Y-m-d H:i:s') . "<br>";
echo "Timezone from php.ini: " . date_default_timezone_get();
?>
