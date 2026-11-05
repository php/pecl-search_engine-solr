--TEST--
SolrUtils::digestXmlResponse - value element containing an element instead of text (for str, int)
--EXTENSIONS--
solr
--FILE--
<?php
$r = SolrUtils::digestXmlResponse('<response><str name="title"><x/></str></response>');
var_dump($r->title);

try {
    SolrUtils::digestXmlResponse('<response><int name="id"><x/></int></response>');
} catch (SolrException $e) {
    echo get_class($e), "\n";
}
?>
--EXPECT--
string(0) ""
SolrException