<?php
session_start();
session_destroy();
header("Location: /durgachandi/"); 
exit();
