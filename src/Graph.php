<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf;

use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;

/**
 * An RDF graph (§3): "a set of RDF triples" — a *set*, so {@see castTriples}
 * collapses term-equal duplicates: a repeated triple is one triple, not an
 * assertion count. Duplicate detection is term equality per position — IRI
 * equality (§3.2, simple string comparison), literal term equality (§3.3),
 * and blank node identifiers, which within one document or store denote the
 * same node (§3.4 note: identifiers are "locally scoped to the file or RDF
 * store").
 *
 * A graph MAY be empty (§4: the default graph "MAY be empty"), so an absent
 * `triples` key defaults to `[]` instead of failing.
 *
 * @see https://www.w3.org/TR/rdf11-concepts/#section-rdf-graph
 */
final readonly class Graph
{
    use DataModel;

    /**
     * Convenience constructor: hydrates through the Describe pipeline via
     * self::from() and copies the resolved values onto this readonly instance.
     * (Optional parameter + `$triples === null` guard, because
     * DataModel::from() instantiates with `new static()` before hydrating —
     * note `new Graph()` with no arguments leaves the readonly property
     * uninitialized, exactly like `new OwlClass()`.)
     *
     * @param list<Triple|array<string, mixed>> $triples Triple instances or Triple contexts
     */
    public function __construct(?array $triples = null)
    {
        if ($triples === null) {
            return; // from() instantiation: from() hydrates this instance next
        }
        $self = self::from([self::triples => $triples]);
        $this->triples = $self->triples;
    }

    /** The context key for the graph's triples. */
    public const triples = 'triples';

    /**
     * The triples of the graph — "a set of RDF triples" (§3), deduplicated by
     * term equality. The list preserves the context's order; the set semantics
     * live in the deduplication, since PHP has no set type.
     *
     * @var list<Triple>
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-rdf-graph
     */
    #[Describe(['cast' => [self::class, 'castTriples'], 'default' => []])]
    public array $triples;

    /**
     * Hydrates each entry as a Triple (instances pass through) and collapses
     * term-equal duplicates, because "an RDF graph is a set of RDF triples" (§3).
     *
     * @param list<Triple|array<string, mixed>> $values
     *
     * @return list<Triple>
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-rdf-graph
     */
    public static function castTriples(mixed $values): array
    {
        $out = [];
        foreach ((array) $values as $entry) {
            $triple = $entry instanceof Triple ? $entry : Triple::from($entry);
            $out[self::key($triple)] = $triple;
        }

        return array_values($out);
    }

    /** A value-based identity key for a triple, so sets can be deduplicated. */
    private static function key(Triple $triple): string
    {
        $term = static fn (Iri|BlankNode|Literal $t): string => match ($t::class) {
            Iri::class => 'u'.$t->value,
            BlankNode::class => 'b'.$t->value,
            Literal::class => 'l'.$t->value."\x1f".($t->language ?? '')."\x1f".($t->datatype ?? ''),
        };

        return $term($triple->subject)."\x1e".$triple->predicate->value."\x1e".$term($triple->object);
    }
}
