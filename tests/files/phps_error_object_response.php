<?php
/* Router for PHP's built-in web server, used by 223.solrclient_phps_error_unserialize_classes.phpt.
 * Answers with HTTP 500 and a phps error body that also carries an object of a test class. */
http_response_code(500);
header('Content-Type: text/plain; charset=utf-8');
echo 'a:2:{'
   . 's:5:"error";a:2:{s:3:"msg";s:9:"Bad query";s:4:"code";i:400;}'
   . 's:5:"extra";O:16:"SolrTestInjected":0:{}'
   . '}';
