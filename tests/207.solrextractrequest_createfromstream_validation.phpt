--TEST--
SolrExtractRequest::createFromStream - Params Validation
--EXTENSIONS--
solr
--FILE--
<?php
try { SolrExtractRequest::createFromStream('data', 'text/plain', new stdClass); }
catch (TypeError $e) { echo get_class($e), "\n"; }
?>
--EXPECT--
TypeError
