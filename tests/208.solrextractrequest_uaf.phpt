--TEST--
SolrExtractRequest - params outlive the caller's variable
--EXTENSIONS--
solr
--ENV--
USE_ZEND_ALLOC=0
--FILE--
<?php
function make_request(): SolrExtractRequest {
    $params = new SolrModifiableParams();
    return SolrExtractRequest::createFromFile(__FILE__, $params);
}   // $params is destroyed here; the request must hold its own reference

$req = make_request();
unset($req);            // free handler releases params
echo "passed\n";
?>
--EXPECT--
passed