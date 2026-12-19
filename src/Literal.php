<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf;

use Zerotoprod\DataModel\DataModel;
use Zerotoprod\DataModel\Describe;

/**
 * A literal (§3.3): "two or three elements — a lexical form, being a Unicode
 * string, which SHOULD be in Normal Form C; a datatype IRI, being an IRI
 * identifying a datatype that determines how the lexical form maps to a
 * literal value; and if and only if the datatype IRI is
 * http://www.w3.org/1999/02/22-rdf-syntax-ns#langString, a non-empty language
 * tag as defined by [BCP47]" (which MUST be well-formed per BCP47 §2.2.9).
 *
 * The iff rule is enforced by the casts, not just cited: a non-empty language
 * tag normalizes the datatype IRI to `rdf:langString` ({@see castDatatype}),
 * and a `rdf:langString` datatype without a language tag is contradictory
 * input ({@see castKind} throws). Both directions are the spec's own rule —
 * "if and only if" — not inference.
 *
 * Absence of the datatype IRI is *asserted absence*, not open-world absence:
 * simple literals are "syntactic sugar for abstract syntax literals with the
 * datatype IRI xsd:string" (§3.3, the simple-literal sentence), so
 * `$datatype === null` with no
 * language tag is the {@see LiteralKind::Simple} kind, and `$language` being
 * null means no tag was carried — neither field defaults to an IRI the
 * context did not assert (the xsd: namespace belongs to the XSD package,
 * Tier 1 candidate #1, not this one).
 *
 * The literal *value* (the pairing of lexical form and value via the
 * datatype's lexical-to-value mapping, §3.3; ill-typed literals "produce a
 * semantic inconsistency but are not syntactically ill-formed" and "MUST be
 * accepted", §3.3) is deliberately not computed here — value spaces belong to
 * the datatype specifications (XSD, Tier 1 candidate #1).
 *
 * Hydrates from an RDF/PHP term context (the {@see TermKind::key} key is
 * accepted and ignored): `Literal::from(['type' => 'literal', 'value' => 'hi',
 * 'lang' => 'en'])`.
 *
 * @see https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal
 */
final readonly class Literal
{
    use DataModel;

    /**
     * Convenience constructor: hydrates through the Describe pipeline via
     * self::from() and copies the resolved values onto this readonly instance.
     * (Optional parameters + `$value === null` guard, because
     * DataModel::from() instantiates with `new static()` before hydrating.)
     */
    public function __construct(
        ?string $value = null,
        ?string $language = null,
        ?string $datatype = null,
    ) {
        if ($value === null) {
            return; // from() instantiation: from() hydrates this instance next
        }
        $self = self::from([
            self::value => $value,
            ...($language !== null ? [self::lang => $language] : []),
            ...($datatype !== null ? [self::datatype => $datatype] : []),
        ]);
        $this->value = $self->value;
        $this->language = $self->language;
        $this->datatype = $self->datatype;
        $this->kind = $self->kind;
    }

    /** The context key for the lexical form (the RDF/PHP term `value` key). */
    public const value = 'value';

    /**
     * The lexical form — "a Unicode string, which SHOULD be in Normal Form C"
     * (§3.3). NFC is not re-validated here, exactly as IRIs are not
     * re-validated against RFC 3987. `required` throws
     * PropertyRequiredException when the key is absent.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal
     */
    #[Describe(['required' => true])]
    public string $value;

    /** The context key for the language tag (the RDF/PHP term `lang` key). */
    public const lang = 'lang';

    /**
     * The language tag, present "if and only if the datatype IRI is
     * http://www.w3.org/1999/02/22-rdf-syntax-ns#langString", a "non-empty
     * language tag as defined by [BCP47]" that "MUST be well-formed according
     * to section 2.2.9 of [BCP47]" (§3.3). Stored as carried: "Lexical
     * representations of language tags MAY be converted to lower case" is an
     * implementation permission, not a normalization this model performs.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal
     */
    #[Describe(['from' => self::lang, 'cast' => [self::class, 'castLanguage']])]
    public ?string $language;

    /** The context key for the datatype IRI (the RDF/PHP term `datatype` key). */
    public const datatype = 'datatype';

    /**
     * The datatype IRI, when the context carries one: null for a simple
     * literal (the §3.3 simple-literal sentence's syntactic sugar — the
     * abstract literal's
     * datatype IRI would be `xsd:string`, but the xsd: namespace has no home
     * in this package), `rdf:langString` for every language-tagged string
     * (the §3.3 iff rule, applied by {@see castDatatype}), and the asserted
     * IRI otherwise. Datatype IRIs are "recognized" per implementation (§5.4);
     * ill-typed literals "MUST [be] accept[ed]" (§3.3), so no recognition
     * check runs here.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal
     * @see https://www.w3.org/TR/rdf11-concepts/#datatype-iris
     */
    #[Describe(['cast' => [self::class, 'castDatatype']])]
    public ?string $datatype;

    /**
     * The literal's kind (§3.3 and its simple-literal note) — derived from the
     * language tag and datatype IRI by {@see castKind}, not asserted by a
     * context key, hence `assign` (which DataModel runs unconditionally).
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal
     */
    #[Describe(['assign' => [self::class, 'castKind']])]
    public LiteralKind $kind;

    /**
     * The language tag as carried by the context, or null: empty-string tags
     * are absent ("a non-empty language tag", §3.3).
     */
    private static function languageOf(array $context): ?string
    {
        $lang = $context[self::lang] ?? null;

        return is_string($lang) && $lang !== '' ? $lang : null;
    }

    /** The datatype IRI as carried by the context, or null when absent/empty. */
    private static function datatypeOf(array $context): ?string
    {
        $datatype = $context[self::datatype] ?? null;

        return is_string($datatype) && $datatype !== '' ? $datatype : null;
    }

    /**
     * The language tag as asserted (§3.3: the third element).
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal
     */
    public static function castLanguage(mixed $value, array $context): ?string
    {
        return self::languageOf($context);
    }

    /**
     * The datatype IRI as asserted, normalized by the §3.3 iff rule: a
     * language tag exists "if and only if the datatype IRI is …langString",
     * so a non-empty tag pins the datatype IRI to `rdf:langString` even when
     * the context omitted or contradicted it.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal
     */
    public static function castDatatype(mixed $value, array $context): ?string
    {
        if (self::languageOf($context) !== null) {
            return Vocabulary::langString;
        }

        return self::datatypeOf($context);
    }

    /**
     * The kind (§3.3 + the simple-literal sentence). The `assign` callable:
     * `$value` is always null (data_model.md) and the root context follows —
     * DataModel auto-detects parameter count, so this 2-parameter signature
     * receives `(null, $context)`.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal
     */
    public static function castKind(mixed $value, array $context): LiteralKind
    {
        if (self::languageOf($context) !== null) {
            return LiteralKind::LanguageTagged;
        }
        $datatype = self::datatypeOf($context);
        if ($datatype === null) {
            return LiteralKind::Simple;
        }
        if ($datatype === Vocabulary::langString) {
            throw new \DomainException(
                'A literal with the datatype IRI rdf:langString requires a non-empty language tag: the language tag '
                .'exists "if and only if" the datatype IRI is rdf:langString (§3.3).'
            );
        }

        return LiteralKind::Typed;
    }

    /**
     * Literal term equality (§3.3): "Two literals are term-equal (the same
     * RDF literal) if and only if the two lexical forms, the two datatype
     * IRIs, and the two language tags (if any) compare equal, character by
     * character. Thus, two literals can have the same value without being the
     * same RDF term" — e.g. `"1"^^xs:integer` and `"01"^^xs:integer`.
     *
     * @see https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal
     */
    public function equals(self $other): bool
    {
        return $this->value === $other->value
            && $this->language === $other->language
            && $this->datatype === $other->datatype;
    }
}
