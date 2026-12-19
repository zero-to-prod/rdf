<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf;

use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;

/**
 * An RDF triple (§3.1): "three components — the subject, which is an IRI or a
 * blank node; the predicate, which is an IRI; the object, which is an IRI, a
 * literal or a blank node" — "conventionally written in the order subject,
 * predicate, object".
 *
 * Each position holds a term class ({@see TermKind}), not a string, because
 * terms are "distinct and distinguishable" (§3.1). The casts enforce the
 * position restrictions: a literal subject or predicate is malformed input
 * ({@see castSubject}/{@see castPredicate} throw), and every term context
 * must carry the {@see TermKind::key} discriminator.
 *
 * @see https://www.w3.org/TR/rdf11-concepts/#section-triples
 */
final readonly class Triple
{
    use DataModel;

    /**
     * Convenience constructor: hydrates through the Describe pipeline via
     * self::from() and copies the resolved values onto this readonly instance.
     * Term instances are accepted and passed through by {@see TermKind::term}.
     * (Optional parameters + `$subject === null` guard, because
     * DataModel::from() instantiates with `new static()` before hydrating.)
     */
    public function __construct(
        Iri|BlankNode|null $subject = null,
        ?Iri $predicate = null,
        Iri|BlankNode|Literal|null $object = null,
    ) {
        if ($subject === null) {
            return; // from() instantiation: from() hydrates this instance next
        }
        $self = self::from([
            self::subject => $subject,
            self::predicate => $predicate,
            self::object => $object,
        ]);
        $this->subject = $self->subject;
        $this->predicate = $self->predicate;
        $this->object = $self->object;
    }

    /** The context key for the subject (the RDF/PHP triple-component key). */
    public const subject = 'subject';

    /**
     * The subject: "an IRI or a blank node" (§3.1) — never a literal, which
     * {@see castSubject} enforces. A union type because the two possible term
     * kinds must stay distinguishable; DataModel assigns union-typed
     * properties raw, so the cast is mandatory.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-triples
     */
    #[Describe(['cast' => [self::class, 'castSubject']])]
    public Iri|BlankNode $subject;

    /** The context key for the predicate (the RDF/PHP triple-component key). */
    public const predicate = 'predicate';

    /**
     * The predicate: "an IRI" (§3.1) — "the predicate itself is an IRI and
     * denotes a property" (§1.2). {@see castPredicate} rejects the other term
     * kinds instead of trusting DataModel's class-typed auto-instantiation,
     * which would silently hydrate an Iri from a literal context.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-triples
     */
    #[Describe(['cast' => [self::class, 'castPredicate']])]
    public Iri $predicate;

    /** The context key for the object (the RDF/PHP triple-component key). */
    public const object = 'object';

    /**
     * The object: "an IRI, a literal or a blank node" (§3.1) — every RDF term.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-triples
     */
    #[Describe(['cast' => [self::class, 'castObject']])]
    public Iri|BlankNode|Literal $object;

    /**
     * The subject (§3.1). Literals are rejected: the subject "is an IRI or a
     * blank node".
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-triples
     */
    public static function castSubject(mixed $value): Iri|BlankNode
    {
        $term = TermKind::term($value);

        return $term instanceof Literal
            ? throw new \DomainException('The subject of an RDF triple is an IRI or a blank node, not a literal (§3.1).')
            : $term;
    }

    /**
     * The predicate (§3.1): an IRI.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-triples
     */
    public static function castPredicate(mixed $value): Iri
    {
        $term = TermKind::term($value);

        return $term instanceof Iri ? $term : throw new \DomainException('The predicate of an RDF triple is an IRI (§3.1).');
    }

    /**
     * The object (§3.1): any RDF term.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-triples
     */
    public static function castObject(mixed $value): Iri|BlankNode|Literal
    {
        return TermKind::term($value);
    }
}
