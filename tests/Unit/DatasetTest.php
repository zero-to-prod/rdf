<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf\Tests;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Rdf\BlankNode;
use Zerotoprod\Rdf\Dataset;
use Zerotoprod\Rdf\Graph;
use Zerotoprod\Rdf\Iri;
use Zerotoprod\Rdf\NamedGraph;

final class DatasetTest extends TestCase
{
    public function testHydratesDefaultAndNamedGraphs(): void
    {
        // §4 — https://www.w3.org/TR/rdf11-concepts/#section-dataset —
        // "exactly one default graph … zero or more named graphs".
        $dataset = Dataset::from([
            'default' => ['triples' => [
                [
                    'subject' => ['type' => 'uri', 'value' => 'https://example.org/s'],
                    'predicate' => ['type' => 'uri', 'value' => 'https://example.org/p'],
                    'object' => ['type' => 'uri', 'value' => 'https://example.org/o'],
                ],
            ]],
            'named' => [
                [
                    'name' => ['type' => 'uri', 'value' => 'https://example.org/graph'],
                    'graph' => ['triples' => []],
                ],
            ],
        ]);
        self::assertCount(1, $dataset->default->triples);
        self::assertCount(1, $dataset->named);
        self::assertEquals(new Iri('https://example.org/graph'), $dataset->named[0]->name);
        self::assertSame([], $dataset->named[0]->graph->triples);
    }

    public function testGraphNameMayBeABlankNode(): void
    {
        // §4 note — https://www.w3.org/TR/rdf11-concepts/#section-dataset —
        // "this specification allows RDF Graphs to be identified using either
        // an IRI or a blank node. SPARQL 1.1 Query Language only allows RDF
        // Graphs to be identified using an IRI."
        $dataset = Dataset::from([
            'default' => ['triples' => []],
            'named' => [['name' => ['type' => 'bnode', 'value' => '_:g'], 'graph' => ['triples' => []]]],
        ]);
        self::assertEquals(new BlankNode('_:g'), $dataset->named[0]->name);
    }

    public function testGraphNamesAreUnique(): void
    {
        // §4 — "Graph names are unique within an RDF dataset"; a context that
        // names two graphs the same is malformed input, so the cast throws.
        $this->expectException(\DomainException::class);
        Dataset::from([
            'default' => ['triples' => []],
            'named' => [
                ['name' => ['type' => 'uri', 'value' => 'https://example.org/g'], 'graph' => ['triples' => []]],
                ['name' => ['type' => 'uri', 'value' => 'https://example.org/g'], 'graph' => ['triples' => []]],
            ],
        ]);
    }

    public function testDefaultGraphIsRequired(): void
    {
        $this->expectException(\Zerotoprod\DataModel\PropertyRequiredException::class);
        Dataset::from([]);
    }

    public function testZeroNamedGraphsAndEmptyDefault(): void
    {
        // "The default graph does not have a name and MAY be empty" (§4);
        // "zero or more named graphs" (§4).
        $dataset = new Dataset(new Graph([]));
        self::assertSame([], $dataset->default->triples);
        self::assertSame([], $dataset->named);
    }
}
