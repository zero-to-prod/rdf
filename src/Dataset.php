<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf;

use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;

/**
 * An RDF dataset (§4): "a collection of RDF graphs, and comprises — exactly
 * one default graph, being an RDF graph. The default graph does not have a
 * name and MAY be empty. Zero or more named graphs. Each named graph is a pair
 * consisting of an IRI or a blank node (the graph name), and an RDF graph.
 * Graph names are unique within an RDF dataset."
 *
 * "Graph names are unique within an RDF dataset" is enforced by
 * {@see castNamed}: a context naming two graphs with the same name is
 * malformed input, not a bigger dataset. Blank nodes "can be shared between
 * graphs in an RDF dataset" (§4) — nothing here partitions nodes per graph.
 *
 * @see https://www.w3.org/TR/rdf11-concepts/#section-dataset
 */
final readonly class Dataset
{
    use DataModel;

    /**
     * Convenience constructor: hydrates through the Describe pipeline via
     * self::from() and copies the resolved values onto this readonly instance.
     * (Optional parameters + `$default === null` guard, because
     * DataModel::from() instantiates with `new static()` before hydrating.)
     *
     * @param list<NamedGraph|array<string, mixed>> $named NamedGraph instances or NamedGraph contexts
     */
    public function __construct(?Graph $default = null, array $named = [])
    {
        if ($default === null) {
            return; // from() instantiation: from() hydrates this instance next
        }
        $self = self::from([self::default => $default, self::named => $named]);
        $this->default = $self->default;
        $this->named = $self->named;
    }

    /** The context key for the default graph. */
    public const default = 'default';

    /**
     * The default graph — "exactly one… does not have a name and MAY be
     * empty" (§4). `required` throws PropertyRequiredException when the key
     * is absent.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-dataset
     */
    #[Describe(['required' => true])]
    public Graph $default;

    /** The context key for the named graphs. */
    public const named = 'named';

    /**
     * The named graphs — "zero or more", names unique within the dataset (§4,
     * enforced by {@see castNamed}). Unasserted ⇒ empty list.
     *
     * @var list<NamedGraph>
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-dataset
     */
    #[Describe(['cast' => [self::class, 'castNamed'], 'default' => []])]
    public array $named;

    /**
     * Hydrates each entry as a NamedGraph (instances pass through) and
     * enforces "Graph names are unique within an RDF dataset" (§4): duplicate
     * names are malformed input, so the cast throws instead of collapsing.
     *
     * @param list<NamedGraph|array<string, mixed>> $values
     *
     * @return list<NamedGraph>
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-dataset
     */
    public static function castNamed(mixed $values): array
    {
        $out = [];
        $names = [];
        foreach ((array) $values as $entry) {
            $namedGraph = $entry instanceof NamedGraph ? $entry : NamedGraph::from($entry);
            $name = $namedGraph->name;
            $key = ($name::class === Iri::class ? 'u' : 'b').$name->value;
            if (isset($names[$key])) {
                throw new \DomainException('Graph names are unique within an RDF dataset (§4).');
            }
            $names[$key] = true;
            $out[] = $namedGraph;
        }

        return $out;
    }
}
