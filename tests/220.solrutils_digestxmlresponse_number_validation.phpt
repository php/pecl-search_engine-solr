--TEST--
SolrUtils::digestXmlResponse - number elements only accept numbers
--EXTENSIONS--
solr
--FILE--
<?php
$xml = <<<XML
<response>
  <int name="valid_int">12</int>
  <int name="trailing_text">12abc</int>
  <int name="empty"></int>
  <int name="terminator">3;</int>
  <double name="valid_double">1.5</double>
  <double name="nan">NaN</double>
  <double name="inf">Infinity</double>
  <double name="neg_inf">-Infinity</double>
  <double name="bad_double">1.5x</double>
</response>
XML;

$r = SolrUtils::digestXmlResponse($xml);

var_dump($r->valid_int);
var_dump($r->trailing_text);
var_dump($r->empty);
var_dump($r->terminator);
var_dump($r->valid_double);
var_dump($r->nan);
var_dump($r->inf);
var_dump($r->neg_inf);
var_dump($r->bad_double);
?>
--EXPECT--
int(12)
NULL
NULL
NULL
float(1.5)
float(NAN)
float(INF)
float(-INF)
NULL
