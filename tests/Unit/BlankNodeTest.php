<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf\Tests;

use PHPUnit\Framework\TestCase;
use Zerotoprod\Rdf\BlankNode;

final class BlankNodeTest extends TestCase
{
    public function testHydratesFromRdfPhpTermContext(): void
    {
        // §3.4 note — https://www.w3.org/TR/rdf11-concepts/#section-blank-nodes
        // — blank node identifiers are "local identifiers… not part of the RDF
        // abstract syntax"; EasyRdf's RDF/PHP shape carries them '_:'-prefixed,
        // so the identifier is stored exactly as the context carries it.
        $bnode = BlankNode::from(['type' => 'bnode', 'value' => '_:b1']);
        self::assertSame('_:b1', $bnode->value);
    }

    public function testConstructorRouteAndStringable(): void
    {
        $bnode = new BlankNode('_:genid1');
        self::assertSame('_:genid1', $bnode->value);
        self::assertSame('_:genid1', (string) $bnode);
    }

    public function testMissingValueThrows(): void
    {
        $this->expectException(\Zerotoprod\DataModel\PropertyRequiredException::class);
        BlankNode::from([]);
    }
}
