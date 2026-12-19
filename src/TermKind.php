<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf;

/**
 * The three kinds an RDF term takes: "IRIs, literals and blank nodes are
 * collectively known as RDF terms", and they are "distinct and
 * distinguishable" — `http://example.org/` as a string literal is neither
 * equal to `http://example.org/` as an IRI, nor to a blank node with the
 * blank node identifier `http://example.org/` (§3.1). That is why graph
 * positions are these classes, not plain strings.
 *
 * Case values are the RDF/PHP term-type discriminators (`uri`, `bnode`,
 * `literal`) — the term context this package hydrates from (the shape
 * EasyRdf's RDF/PHP serialisation emits and the `php` parser consumes, which
 * is how this repository's adapters emit and re-parse terms). They are
 * serialization keys, not vocabulary IRIs; the kinds themselves are what
 * §3.1 makes normative.
 *
 * @see https://www.w3.org/TR/rdf11-concepts/#section-triples
 */
enum TermKind: string
{
    /** The context key carrying a term's kind (`uri` | `bnode` | `literal`). */
    public const key = 'type';

    /** An IRI (§3.2). */
    case Iri = 'uri';

    /** A blank node (§3.4). */
    case BlankNode = 'bnode';

    /** A literal (§3.3). */
    case Literal = 'literal';

    /**
     * Hydrates one RDF term from its RDF/PHP term context, or passes an
     * already-hydrated term instance through. Term contexts without the
     * {@see key} discriminator are malformed: which term a context denotes
     * is not recoverable without it ("IRIs, literals and blank nodes are
     * distinct and distinguishable", §3.1).
     *
     * @param Iri|BlankNode|Literal|array $value a term context or a term instance
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-triples
     */
    public static function term(mixed $value): Iri|BlankNode|Literal
    {
        if ($value instanceof Iri || $value instanceof BlankNode || $value instanceof Literal) {
            return $value;
        }
        $kind = is_array($value) ? self::tryFrom((string) ($value[self::key] ?? '')) : null;

        return match ($kind) {
            self::Iri => Iri::from($value),
            self::BlankNode => BlankNode::from($value),
            self::Literal => Literal::from($value),
            default => throw new \DomainException(
                "An RDF term context needs a '".self::key."' key whose value is 'uri', 'bnode' or 'literal' (§3.1)."
            ),
        };
    }
}
