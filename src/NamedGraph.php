<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf;

use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;

/**
 * One entry of an RDF dataset (§4): "Each named graph is a pair consisting of
 * an IRI or a blank node (the graph name), and an RDF graph."
 *
 * The graph name may be a blank node in this specification ("this
 * specification allows RDF Graphs to be identified using either an IRI or a
 * blank node. SPARQL 1.1 Query Language only allows RDF Graphs to be
 * identified using an IRI", §4 note) — {@see castName} accepts both and
 * rejects literals.
 *
 * @see https://www.w3.org/TR/rdf11-concepts/#section-dataset
 */
final readonly class NamedGraph
{
    use DataModel;

    /**
     * Convenience constructor: hydrates through the Describe pipeline via
     * self::from() and copies the resolved values onto this readonly instance.
     * (Optional parameters + `$name === null` guard, because
     * DataModel::from() instantiates with `new static()` before hydrating.)
     */
    public function __construct(
        Iri|BlankNode|null $name = null,
        ?Graph $graph = null,
    ) {
        if ($name === null) {
            return; // from() instantiation: from() hydrates this instance next
        }
        $self = self::from([
            self::name => $name,
            ...($graph !== null ? [self::graph => $graph] : []),
        ]);
        $this->name = $self->name;
        $this->graph = $self->graph;
    }

    /** The context key for the graph name (the RDF/PHP `graph` component key). */
    public const name = 'name';

    /**
     * The graph name: "an IRI or a blank node" (§4). The §4 note adds that the
     * name "is not required to denote the graph. It is merely syntactically
     * paired with the graph."
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-dataset
     */
    #[Describe(['cast' => [self::class, 'castName']])]
    public Iri|BlankNode $name;

    /** The context key for the named graph (the RDF/PHP `graph` component key). */
    public const graph = 'graph';

    /**
     * The named graph itself. `required` throws PropertyRequiredException when
     * the key is absent: the pair needs both halves (§4). Empty graphs are
     * legal — some implementations "do not track empty named graphs"
     * (§4 note).
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-dataset
     */
    #[Describe(['required' => true])]
    public Graph $graph;

    /**
     * The graph name (§4): "an IRI or a blank node" — literals are rejected,
     * and the term context must carry the {@see TermKind::key} discriminator.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-dataset
     */
    public static function castName(mixed $value): Iri|BlankNode
    {
        $term = TermKind::term($value);

        return $term instanceof Literal
            ? throw new \DomainException('A graph name is an IRI or a blank node, not a literal (§4).')
            : $term;
    }
}
