<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf\Tests;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Rdf\Literal;
use Zerotoprod\Rdf\LiteralKind;
use Zerotoprod\Rdf\Vocabulary;

final class LiteralTest extends TestCase
{
    public function testSimpleLiteral(): void
    {
        // §3.3 (simple-literal sentence) — https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal
        // — simple literals ("only a lexical form without any datatype IRI or
        // language tag") are "syntactic sugar for abstract syntax literals
        // with the datatype IRI xsd:string"; the model stores the asserted
        // absence (null), the kind records the sugar.
        $literal = Literal::from(['type' => 'literal', 'value' => 'hello', 'lang' => null, 'datatype' => null]);
        self::assertSame('hello', $literal->value);
        self::assertNull($literal->language);
        self::assertNull($literal->datatype);
        self::assertSame(LiteralKind::Simple, $literal->kind);
    }

    public function testLanguageTaggedLiteralNormalizesDatatypeToLangString(): void
    {
        // §3.3 — https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal —
        // a language tag exists "if and only if the datatype IRI is
        // http://www.w3.org/1999/02/22-rdf-syntax-ns#langString"; EasyRdf
        // carries language-tagged strings without a datatype key (empty keys
        // are dropped), so the cast applies the spec's own iff rule.
        $french = Literal::from(['type' => 'literal', 'value' => 'bonjour', 'lang' => 'fr', 'datatype' => null]);
        self::assertSame('fr', $french->language);
        self::assertSame(Vocabulary::langString, $french->datatype);
        self::assertSame(LiteralKind::LanguageTagged, $french->kind);
        // …and also when the context already carried the langString datatype.
        $explicit = Literal::from(['type' => 'literal', 'value' => 'hi', 'lang' => 'en', 'datatype' => Vocabulary::langString]);
        self::assertSame(Vocabulary::langString, $explicit->datatype);
        self::assertSame(LiteralKind::LanguageTagged, $explicit->kind);
        // Language tags are stored as carried: lowercasing is an implementation
        // permission ("MAY be converted to lower case", §3.3), not a rule.
        self::assertSame('EN', Literal::from(['type' => 'literal', 'value' => 'hi', 'lang' => 'EN'])->language);
    }

    public function testTypedLiteral(): void
    {
        // §3.3 — the datatype IRI "determines how the lexical form maps to a
        // literal value"; recognition is per implementation (§5.4), so any
        // IRI is stored and no value mapping runs here.
        $integer = Literal::from(['type' => 'literal', 'value' => '1', 'datatype' => 'http://www.w3.org/2001/XMLSchema#integer']);
        self::assertSame('1', $integer->value);
        self::assertNull($integer->language);
        self::assertSame('http://www.w3.org/2001/XMLSchema#integer', $integer->datatype);
        self::assertSame(LiteralKind::Typed, $integer->kind);
        // An unrecognized datatype IRI is fine: ill-typed literals "MUST [be]
        // accept[ed]" (§3.3); one typed with an unrecognized IRI "is treated
        // just like an unknown IRI, i.e. as referring to an unknown thing"
        // (§5.4).
        $unknown = Literal::from(['type' => 'literal', 'value' => 'x', 'datatype' => 'https://example.org/datatype']);
        self::assertSame(LiteralKind::Typed, $unknown->kind);
    }

    public function testLangStringWithoutLanguageTagThrows(): void
    {
        // The iff rule (§3.3) makes a rdf:langString literal without a
        // non-empty language tag contradictory input, like
        // Vocabulary::membership(0) is out-of-range input.
        $this->expectException(\DomainException::class);
        Literal::from(['type' => 'literal', 'value' => 'x', 'datatype' => Vocabulary::langString]);
    }

    public function testTermEquality(): void
    {
        // §3.3 — https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal —
        // "Two literals are term-equal … if and only if the two lexical
        // forms, the two datatype IRIs, and the two language tags (if any)
        // compare equal, character by character. Thus, two literals can have
        // the same value without being the same RDF term."
        $xsdInteger = 'http://www.w3.org/2001/XMLSchema#integer';
        self::assertTrue((new Literal('1', datatype: $xsdInteger))->equals(new Literal('1', datatype: $xsdInteger)));
        self::assertFalse((new Literal('1', datatype: $xsdInteger))->equals(new Literal('01', datatype: $xsdInteger)));
        self::assertFalse((new Literal('bonjour', language: 'fr'))->equals(new Literal('bonjour')));
        self::assertFalse((new Literal('hi', language: 'EN'))->equals(new Literal('hi', language: 'en')));
    }

    public function testConstructorRoute(): void
    {
        $literal = new Literal('42', datatype: 'http://www.w3.org/2001/XMLSchema#integer');
        self::assertSame('42', $literal->value);
        self::assertNull($literal->language);
        self::assertSame('http://www.w3.org/2001/XMLSchema#integer', $literal->datatype);
        self::assertSame(LiteralKind::Typed, $literal->kind);
    }

    public function testMissingValueThrows(): void
    {
        $this->expectException(\Zerotoprod\DataModel\PropertyRequiredException::class);
        Literal::from([]);
    }
}
