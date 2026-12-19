<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf\Tests;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Rdf\BlankNode;
use Zerotoprod\Rdf\Iri;
use Zerotoprod\Rdf\Literal;
use Zerotoprod\Rdf\Triple;

final class TripleTest extends TestCase
{
    public function testHydratesFromRdfPhpTermContexts(): void
    {
        // §3.1 — https://www.w3.org/TR/rdf11-concepts/#section-triples — the
        // subject "is an IRI or a blank node", the predicate "is an IRI", the
        // object "is an IRI, a literal or a blank node".
        $triple = Triple::from([
            'subject' => ['type' => 'uri', 'value' => 'https://example.org/#spiderman'],
            'predicate' => ['type' => 'uri', 'value' => 'http://www.w3.org/2000/01/rdf-schema#label'],
            'object' => ['type' => 'literal', 'value' => 'Spider-Man', 'lang' => 'en', 'datatype' => null],
        ]);
        self::assertEquals(new Iri('https://example.org/#spiderman'), $triple->subject);
        self::assertEquals(new Iri('http://www.w3.org/2000/01/rdf-schema#label'), $triple->predicate);
        self::assertEquals(new Literal('Spider-Man', language: 'en'), $triple->object);
    }

    public function testConstructorRouteAcceptsTermInstances(): void
    {
        $triple = new Triple(
            new BlankNode('_:b1'),
            new Iri('https://example.org/knows'),
            new Iri('https://example.org/#spiderman'),
        );
        self::assertEquals(new BlankNode('_:b1'), $triple->subject);
        self::assertEquals(new Iri('https://example.org/knows'), $triple->predicate);
        self::assertEquals(new Iri('https://example.org/#spiderman'), $triple->object);
    }

    public function testSubjectCannotBeALiteral(): void
    {
        $this->expectException(\DomainException::class);
        Triple::from([
            'subject' => ['type' => 'literal', 'value' => 'nope'],
            'predicate' => ['type' => 'uri', 'value' => 'https://example.org/p'],
            'object' => ['type' => 'uri', 'value' => 'https://example.org/o'],
        ]);
    }

    public function testPredicateMustBeAnIri(): void
    {
        $this->expectException(\DomainException::class);
        Triple::from([
            'subject' => ['type' => 'uri', 'value' => 'https://example.org/s'],
            'predicate' => ['type' => 'bnode', 'value' => '_:p'],
            'object' => ['type' => 'uri', 'value' => 'https://example.org/o'],
        ]);
    }

    public function testMissingTypeDiscriminatorThrows(): void
    {
        // Terms are "distinct and distinguishable" (§3.1), so a term context
        // without the 'type' discriminator is malformed in a triple position.
        $this->expectException(\DomainException::class);
        Triple::from([
            'subject' => ['value' => 'https://example.org/s'],
            'predicate' => ['type' => 'uri', 'value' => 'https://example.org/p'],
            'object' => ['type' => 'uri', 'value' => 'https://example.org/o'],
        ]);
    }

    public function testMissingSubjectThrows(): void
    {
        $this->expectException(\DomainException::class);
        Triple::from([]);
    }
}
