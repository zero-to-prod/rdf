<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf\Tests;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Rdf\Graph;
use Zerotoprod\Rdf\Iri;
use Zerotoprod\Rdf\Literal;
use Zerotoprod\Rdf\Triple;

final class GraphTest extends TestCase
{
    public function testHydratesTriples(): void
    {
        // §3 — https://www.w3.org/TR/rdf11-concepts/#section-rdf-graph — "An
        // RDF graph is a set of RDF triples."
        $graph = Graph::from(['triples' => [
            [
                'subject' => ['type' => 'uri', 'value' => 'https://example.org/s'],
                'predicate' => ['type' => 'uri', 'value' => 'https://example.org/p'],
                'object' => ['type' => 'uri', 'value' => 'https://example.org/o'],
            ],
            [
                'subject' => ['type' => 'uri', 'value' => 'https://example.org/s'],
                'predicate' => ['type' => 'uri', 'value' => 'https://example.org/p'],
                'object' => ['type' => 'literal', 'value' => 'text', 'lang' => null, 'datatype' => null],
            ],
        ]]);
        self::assertCount(2, $graph->triples);
        self::assertInstanceOf(Triple::class, $graph->triples[0]);
        self::assertEquals(new Literal('text'), $graph->triples[1]->object);
    }

    public function testIsASetOfTriples(): void
    {
        // Duplicates collapse: the same triple twice is one triple, because a
        // graph is a set (§3). Term-unequal literals stay distinct (§3.3).
        $triple = [
            'subject' => ['type' => 'uri', 'value' => 'https://example.org/s'],
            'predicate' => ['type' => 'uri', 'value' => 'https://example.org/p'],
            'object' => ['type' => 'literal', 'value' => '1', 'lang' => null, 'datatype' => null],
        ];
        $graph = Graph::from(['triples' => [$triple, $triple, [...$triple, 'object' => ['type' => 'literal', 'value' => '01', 'lang' => null, 'datatype' => null]]]]);
        self::assertCount(2, $graph->triples);
        // Blank node identifiers denote the same node within one document or
        // store (§3.4 note), so _:b1 deduplicates against _:b1 too.
        $bnodeTriple = [
            'subject' => ['type' => 'bnode', 'value' => '_:b1'],
            'predicate' => ['type' => 'uri', 'value' => 'https://example.org/p'],
            'object' => ['type' => 'uri', 'value' => 'https://example.org/o'],
        ];
        self::assertCount(1, Graph::from(['triples' => [$bnodeTriple, $bnodeTriple]])->triples);
    }

    public function testMayBeEmpty(): void
    {
        // §4 — https://www.w3.org/TR/rdf11-concepts/#section-dataset — the
        // default graph "MAY be empty", so an empty graph is a graph.
        self::assertSame([], Graph::from([])->triples);
        self::assertSame([], (new Graph([]))->triples);
    }

    public function testInstancePassthrough(): void
    {
        $triple = new Triple(new Iri('https://example.org/s'), new Iri('https://example.org/p'), new Literal('x'));
        $graph = new Graph([$triple, $triple]);
        self::assertCount(1, $graph->triples);
        self::assertSame($triple, $graph->triples[0]);
    }
}
