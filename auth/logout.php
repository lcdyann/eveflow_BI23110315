<?php
session_start();
session_unset();
session_destroy();

// Redirect to index.php in root
header("Location: /eveflow_BI23110315/index.php");
exit;
