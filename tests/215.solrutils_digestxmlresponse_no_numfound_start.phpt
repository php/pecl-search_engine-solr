--TEST--
SolrUtils::digestXmlResponse - <result> without numFound or start
--EXTENSIONS--
solr
--FILE--
<?php
$xml = <<<XML
<response>
  <result name="response" start="0">
    <doc>
      <int name="id">2</int>
    </doc>
  </result>
</response>
XML;
$r = SolrUtils::digestXmlResponse($xml);
var_dump($r->response->numFound, count($r->response->docs));

$xml = <<<XML
<response>
  <result name="response" numFound="1">
    <doc>
      <int name="id">2</int>
    </doc>
  </result>
</response>
XML;
$r = SolrUtils::digestXmlResponse($xml);
var_dump($r->response->start, count($r->response->docs));
?>
--EXPECT--
int(0)
int(1)
int(0)
int(1)
