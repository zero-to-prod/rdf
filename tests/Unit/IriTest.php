<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf\Tests;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Rdf\Iri;

final class IriTest extends TestCase
{
    public function testHydratesFromRdfPhpTermContext(): void
    {
        // §3.2 — https://www.w3.org/TR/rdf11-concepts/#section-IRIs — an IRI
        // "conforms to the syntax defined in RFC 3987"; the term context's
        // 'type' discriminator is accepted and ignored.
        $iri = Iri::from(['type' => 'uri', 'value' => 'https://example.org/a#b']);
        self::assertSame('https://example.org/a#b', $iri->value);
        // The discriminator key is optional outside a triple position.
        self::assertSame('https://example.org/a#b', Iri::from(['value' => 'https://example.org/a#b'])->value);
    }

    public function testConstructorRouteAndStringable(): void
    {
        $iri = new Iri('https://example.org/');
        self::assertSame('https://example.org/', $iri->value);
        self::assertSame('https://example.org/', (string) $iri);
    }

    public function testEqualityIsSimpleStringComparisonWithoutNormalization(): void
    {
        // §3.2 — https://www.w3.org/TR/rdf11-concepts/#section-IRIs — "Two
        // IRIs are equal if and only if they are equivalent under Simple
        // String Comparison… Further normalization MUST NOT be performed when
        // comparing IRIs for equality."
        self::assertTrue((new Iri('http://a/'))->equals(new Iri('http://a/')));
        self::assertFalse((new Iri('http://a/'))->equals(new Iri('HTTP://A/')));
        self::assertFalse((new Iri('http://a/'))->equals(new Iri('http://a')));
    }

    public function testMissingValueThrows(): void
    {
        $this->expectException(\Zerotoprod\DataModel\PropertyRequiredException::class);
        Iri::from([]);
    }
}
