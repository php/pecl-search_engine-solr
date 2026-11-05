--TEST--
SolrObject - offsetGet on an object without properties
--EXTENSIONS--
solr
--FILE--
<?php
$obj = new SolrObject();
var_dump($obj['id']);
var_dump(isset($obj->id));
?>
--EXPECT--
NULL
bool(false)
