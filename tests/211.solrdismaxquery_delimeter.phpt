--TEST--
SolrDisMaxQuery - phrase fields with boost and slop
--EXTENSIONS--
solr
--FILE--
<?php
$pf = new SolrDisMaxQuery();
$pf->addPhraseField('title', 2, 3);
echo $pf->toString(), "\n";

$pf2 = new SolrDisMaxQuery();
$pf2->addBigramPhraseField('title', 2, 3);
echo $pf2->toString(), "\n";

$pf3 = new SolrDisMaxQuery();
$pf3->addTrigramPhraseField('title', 2, 3);
echo $pf3->toString(), "\n";
?>
--EXPECT--
defType=edismax&pf=title~3^2
defType=edismax&pf2=title~3^2
defType=edismax&pf3=title~3^2