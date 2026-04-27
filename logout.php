<?php
session_start();
session_destroy(); // Session အကုန်ဖျက်မယ်
header("Location: index.php"); // Home ကို ပြန်ပို့မယ်
exit();
?>