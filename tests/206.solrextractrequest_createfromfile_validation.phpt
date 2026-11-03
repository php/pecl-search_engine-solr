--TEST--
SolrExtractRequest::createFromFile - Params Validation
--EXTENSIONS--
solr
--FILE--
<?php
try { SolrExtractRequest::createFromFile(__FILE__, new stdClass); }
catch (TypeError $e) { echo get_class($e), "\n"; }
?>
--EXPECT--
TypeError