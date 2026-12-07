<?php require_once 'config.php';
// VULN (Local File Inclusion): the "page" parameter is passed straight to include().
// e.g. page.php?page=../config.php  |  page.php?page=php://filter/convert.base64-encode/resource=config.php
// Combined with the unrestricted avatar upload this escalates to remote code execution.
$pageTitle = 'Information'; require 'header.php';
$page = $_GET['page'] ?? 'pages/about.php';
include($page);
require 'footer.php';
