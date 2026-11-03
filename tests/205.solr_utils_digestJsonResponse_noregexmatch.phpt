--TEST--
SolrUtils - digestJsonResponse with non-object JSON (no regex match) should not crash
--EXTENSIONS--
solr
--FILE--
<?php
var_dump(SolrUtils::digestJsonResponse('9223372036854775807'));
var_dump(SolrUtils::digestJsonResponse('"x"'));
var_dump(SolrUtils::digestJsonResponse('true'));
var_dump(SolrUtils::digestJsonResponse('[1,2]'));
var_dump(SolrUtils::digestJsonResponse('[]'));

$o = SolrUtils::digestJsonResponse('{"a":1}');
var_dump($o instanceof SolrObject, $o->a);
?>
--EXPECT--
int(9223372036854775807)
string(1) "x"
bool(true)
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
array(0) {
}
bool(true)
int(1)