<?php
/* Router for PHP's built-in web server, used by 219.solrresponse_phps_unserialize_classes.phpt.
 * Answers every request with a phps body whose "response" value is an object of a test class. */
header('Content-Type: text/plain; charset=utf-8');
echo 'a:2:{s:14:"responseHeader";a:1:{s:6:"status";i:0;}s:8:"response";O:16:"SolrTestInjected":0:{}}';
