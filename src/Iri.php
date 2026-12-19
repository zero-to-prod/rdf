<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf;

use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;

/**
 * An IRI (§3.2): "a Unicode string that conforms to the syntax defined in
 * RFC 3987". In the RDF abstract syntax IRIs MUST be absolute and MAY contain
 * a fragment identifier; RFC 3987 syntax is not re-validated here, exactly as
 * `RdfsClass` does not re-validate IRIs against RFC 3987.
 *
 * One of the three RDF terms (§3.1); a class rather than a plain string
 * because terms are "distinct and distinguishable" (§3.1): the same string as
 * an IRI, a literal, or a blank node identifier denotes three different terms.
 *
 * Hydrates from an RDF/PHP term context (the {@see TermKind::key} key is
 * accepted and ignored): `Iri::from(['type' => 'uri', 'value' => $iri])`.
 *
 * @see https://www.w3.org/TR/rdf11-concepts/#section-IRIs
 */
final readonly class Iri implements \Stringable
{
    use DataModel;

    /**
     * Convenience constructor: hydrates through the Describe pipeline via
     * self::from() and copies the resolved values onto this readonly instance.
     *
     * Every parameter is optional because DataModel::from() instantiates with
     * `new static()` (no arguments) before hydrating — a required parameter
     * would throw ArgumentCountError on every `from()` call — and the
     * `$value === null` guard keeps that instantiation path from re-entering
     * hydration (from() then populates the instance itself, in class scope,
     * which is how readonly properties get initialized). Note `new Iri()`
     * with no arguments leaves the readonly property uninitialized, exactly
     * like `new OwlClass()`.
     */
    public function __construct(?string $value = null)
    {
        if ($value === null) {
            return; // from() instantiation: from() hydrates this instance next
        }
        $self = self::from([self::value => $value]);
        $this->value = $self->value;
    }

    /** The context key for the IRI (the RDF/PHP term `value` key). */
    public const value = 'value';

    /**
     * The IRI. `required` throws PropertyRequiredException when the key is
     * absent.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-IRIs
     */
    #[Describe(['required' => true])]
    public string $value;

    /**
     * IRI equality (§3.2): "Two IRIs are equal if and only if they are
     * equivalent under Simple String Comparison according to section 5.1 of
     * [RFC3987]. Further normalization MUST NOT be performed when comparing
     * IRIs for equality."
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-IRIs
     */
    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    /** An IRI is a Unicode string (§3.2). */
    public function __toString(): string
    {
        return $this->value;
    }
}
