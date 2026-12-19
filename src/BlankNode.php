<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf;

use Stringable;
use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;

/**
 * A blank node (§3.4): "disjoint from IRIs and literals. Otherwise, the set
 * of possible blank nodes is arbitrary. RDF makes no reference to any
 * internal structure of blank nodes." Unlike IRIs and literals, blank nodes
 * do not identify specific resources (§1.2) — statements involving them say
 * that something with the given relationships exists, without naming it.
 *
 * The `$value` held here is the *blank node identifier* (§3.4 note): "local
 * identifiers that are used in some concrete RDF syntaxes or RDF store
 * implementations… not part of the RDF abstract syntax". It is stored exactly
 * as the context carries it — EasyRdf's RDF/PHP shape prefixes identifiers
 * with `_:` (Turtle's notation) — because the syntactic restrictions "depend
 * on the concrete RDF syntax or implementation" (§3.4 note). Identifiers are
 * locally scoped, so equality is not defined here the way IRI equality
 * (§3.2) or literal term equality (§3.3) is: two instances with the same
 * identifier are the same node only within one document or store.
 *
 * Hydrates from an RDF/PHP term context (the {@see TermKind::key} key is
 * accepted and ignored): `BlankNode::from(['type' => 'bnode', 'value' => '_:b1'])`.
 *
 * @see https://www.w3.org/TR/rdf11-concepts/#section-blank-nodes
 */
readonly class BlankNode implements Stringable
{
    use DataModel;

    /**
     * Convenience constructor: hydrates through the Describe pipeline via
     * self::from() and copies the resolved values onto this readonly instance.
     * (Optional parameter + null guard, because DataModel::from() instantiates
     * with `new static()` before hydrating.)
     */
    public function __construct(?string $value = null)
    {
        if ($value === null) {
            return; // from() instantiation: from() hydrates this instance next
        }
        $self = self::from([self::value => $value]);
        $this->value = $self->value;
    }

    /** The context key for the blank node identifier (the RDF/PHP term `value` key). */
    public const value = 'value';

    /**
     * The blank node identifier, as the context carries it. `required` throws
     * PropertyRequiredException when the key is absent.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-blank-nodes
     */
    #[Describe(['required' => true])]
    public string $value;

    /**
     * Blank node identifiers are "local identifiers… not persistent or
     * portable identifiers for blank nodes" (§3.4 note); where stronger
     * identification is needed, systems mint Skolem IRIs (§3.5).
     */
    public function __toString(): string
    {
        return $this->value;
    }
}
