--TEST--
SolrDisMaxQuery - slop setters reject a non-int argument and do not use it
--EXTENSIONS--
solr
--FILE--
<?php
$q = new SolrDisMaxQuery();

try {
    $q->setPhraseSlop(1.5);
} catch (SolrIllegalArgumentException $e) {
    echo $e->getMessage(), "\n";
}

try {
    $q->setQueryPhraseSlop(1.5);
} catch (SolrIllegalArgumentException $e) {
    echo $e->getMessage(), "\n";
}

try {
    $q->setBigramPhraseSlop(1.5);
} catch (SolrIllegalArgumentException $e) {
    echo $e->getMessage(), "\n";
}

try {
    $q->setTrigramPhraseSlop(1.5);
} catch (SolrIllegalArgumentException $e) {
    echo $e->getMessage(), "\n";
}

echo $q->toString(), "\n";
?>
--EXPECT--
Argument 1 must be an int
Argument 1 must be an int
Argument 1 must be an int
Argument 1 must be an int
defType=edismax
