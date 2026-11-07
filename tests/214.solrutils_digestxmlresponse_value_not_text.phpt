--TEST--
SolrUtils::digestXmlResponse - value element containing an element instead of text (for str, int)
--EXTENSIONS--
solr
--FILE--
<?php
$r = SolrUtils::digestXmlResponse('<response><str name="title"><x/></str></response>');
var_dump($r->title);

$r = SolrUtils::digestXmlResponse('<response><int name="id"><x/></int></response>');
var_dump($r->id);
?>
--EXPECT--
string(0) ""
NULL