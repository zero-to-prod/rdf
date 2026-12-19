<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf\Tests;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Rdf\BlankNode;
use Zerotoprod\Rdf\Iri;
use Zerotoprod\Rdf\Literal;
use Zerotoprod\Rdf\TermKind;

final class TermKindTest extends TestCase
{
    public function testDiscriminatorsAreTheRdfPhpTermTypeKeys(): void
    {
        self::assertSame('type', TermKind::key);
        self::assertSame('uri', TermKind::Iri->value);
        self::assertSame('bnode', TermKind::BlankNode->value);
        self::assertSame('literal', TermKind::Literal->value);
    }

    public function testTermHydratesEachKind(): void
    {
        self::assertEquals(new Iri('https://example.org/'), TermKind::term(['type' => 'uri', 'value' => 'https://example.org/']));
        self::assertEquals(new BlankNode('_:b1'), TermKind::term(['type' => 'bnode', 'value' => '_:b1']));
        self::assertEquals(
            new Literal('hello'),
            TermKind::term(['type' => 'literal', 'value' => 'hello', 'lang' => null, 'datatype' => null])
        );
    }

    public function testTermPassesInstancesThrough(): void
    {
        $iri = new Iri('https://example.org/');
        self::assertSame($iri, TermKind::term($iri));
        $literal = new Literal('hi', language: 'en');
        self::assertSame($literal, TermKind::term($literal));
    }

    public function testMissingDiscriminatorThrows(): void
    {
        $this->expectException(\DomainException::class);
        TermKind::term(['value' => 'https://example.org/']);
    }
}
