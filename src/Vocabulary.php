<?php

declare(strict_types=1);

namespace ZeroToProd\Rdf;

/**
 * The RDF Schema 1.1 vocabulary: every class (§6.1) and property (§6.2) IRI of
 * the two core namespaces, plus the special terms defined outside the summary
 * tables (rdf:nil, §5.2.4; the rdf:_n membership properties, §5.1.5/§6.2).
 *
 * The value objects (`RdfsClass`, `RdfsProperty`) define their field constants
 * in terms of these, so the vocabulary has a single home.
 *
 * @see https://www.w3.org/TR/rdf-schema/#ch_summary
 * @see https://www.w3.org/TR/rdf-schema/#ch_sumclasses
 * @see https://www.w3.org/TR/rdf-schema/#ch_sumproperties
 */
final class Vocabulary
{
    /** The rdf: namespace IRI (§1).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_introduction
     */
    public const rdf = 'http://www.w3.org/1999/02/22-rdf-syntax-ns#';

    /** The rdfs: namespace IRI (§1).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_introduction
     */
    public const rdfs = 'http://www.w3.org/2000/01/rdf-schema#';

    // Classes — Table §6.1, in table order.

    /** The class resource, everything (§6.1); the class of everything, and
     * all other classes are subclasses of it (§2.1).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_resource
     */
    public const Resource = self::rdfs . 'Resource';

    /** The class of literal values, e.g. textual strings and integers (§6.1);
     * a subclass of rdfs:Resource (§2.3).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_literal
     */
    public const Literal = self::rdfs . 'Literal';

    /** The class of language-tagged string literal values (§6.1); an instance
     * of rdfs:Datatype and a subclass of rdfs:Literal (§2.5).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_langstring
     */
    public const langString = self::rdf . 'langString';

    /** The class of HTML literal values (§2.6 — non-normative).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_html
     */
    public const HTML = self::rdf . 'HTML';

    /** The class of XML literal values (§2.7 — non-normative).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_xmlliteral
     */
    public const XMLLiteral = self::rdf . 'XMLLiteral';

    /** The class of classes (§6.1); an instance of itself (§2.2). Named
     * `Class_` because `class` is reserved for `::class` name fetching.
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_class
     */
    public const Class_ = self::rdfs . 'Class';

    /** The class of RDF properties (§6.1, §2.8).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_property
     */
    public const Property = self::rdf . 'Property';

    /** The class of RDF datatypes (§6.1); an instance of and a subclass of
     * rdfs:Class, and each of its instances is a subclass of rdfs:Literal (§2.4).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_datatype
     */
    public const Datatype = self::rdfs . 'Datatype';

    /** The class of RDF statements (§5.3.1).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_statement
     */
    public const Statement = self::rdf . 'Statement';

    /** The class of unordered containers (§5.1.2).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_bag
     */
    public const Bag = self::rdf . 'Bag';

    /** The class of ordered containers (§5.1.3).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_seq
     */
    public const Seq = self::rdf . 'Seq';

    /** The class of containers of alternatives (§5.1.4).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_alt
     */
    public const Alt = self::rdf . 'Alt';

    /** The class of RDF containers (§6.1); a super-class of the RDF Container
     * classes, i.e. rdf:Bag, rdf:Seq, rdf:Alt (§5.1.1).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_container
     */
    public const Container = self::rdfs . 'Container';

    /** The class of container membership properties rdf:_1, rdf:_2, … (§5.1.5).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_containermembershipproperty
     */
    public const ContainerMembershipProperty = self::rdfs . 'ContainerMembershipProperty';

    /** The class of RDF lists (§5.2.1).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_list
     */
    public const List = self::rdf . 'List';

    // Properties — Table §6.2, in table order.

    /** The subject is an instance of a class (§3.3).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_type
     */
    public const type = self::rdf . 'type';

    /** The subject is a subclass of a class; transitive (§3.4).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_subclassof
     */
    public const subClassOf = self::rdfs . 'subClassOf';

    /** The subject is a subproperty of a property; transitive (§3.5).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_subpropertyof
     */
    public const subPropertyOf = self::rdfs . 'subPropertyOf';

    /** A domain of the subject property (§3.2).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_domain
     */
    public const domain = self::rdfs . 'domain';

    /** A range of the subject property (§3.1).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_range
     */
    public const range = self::rdfs . 'range';

    /** A human-readable name for the subject (§3.6).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_label
     */
    public const label = self::rdfs . 'label';

    /** A description of the subject resource (§3.7).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_comment
     */
    public const comment = self::rdfs . 'comment';

    /** A member of the subject resource; super-property of all rdf:_n (§5.1.6).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_member
     */
    public const member = self::rdfs . 'member';

    /** The first item in the subject RDF list (§5.2.2).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_first
     */
    public const first = self::rdf . 'first';

    /** The rest of the subject RDF list after the first item (§5.2.3).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_rest
     */
    public const rest = self::rdf . 'rest';

    /** Further information about the subject resource (§5.4.1).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_seealso
     */
    public const seeAlso = self::rdfs . 'seeAlso';

    /** The definition of the subject resource; a subproperty of rdfs:seeAlso (§5.4.2).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_isdefinedby
     */
    public const isDefinedBy = self::rdfs . 'isDefinedBy';

    /** Idiomatic property used for structured values (§5.4.3).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_value
     */
    public const value = self::rdf . 'value';

    /** The subject of the subject RDF statement (§5.3.2).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_subject
     */
    public const subject = self::rdf . 'subject';

    /** The predicate of the subject RDF statement (§5.3.3).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_predicate
     */
    public const predicate = self::rdf . 'predicate';

    /** The object of the subject RDF statement (§5.3.4).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_object
     */
    public const object = self::rdf . 'object';

    /** The empty rdf:List (§5.2.4).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_nil
     */
    public const nil = self::rdf . 'nil';

    /**
     * The container membership property rdf:_nnn (§5.1.5), where nnn is "the
     * decimal representation of an integer greater than 0 with no leading
     * zeros"; each rdf:_n is a subproperty of rdfs:member and an instance of
     * rdfs:ContainerMembershipProperty (§6.2 closing paragraph).
     *
     * @see https://www.w3.org/TR/rdf-schema/#ch_containermembershipproperty
     * @see https://www.w3.org/TR/rdf-schema/#ch_sumproperties
     */
    public static function membership(int $n): string
    {
        if ($n < 1) {
            throw new \DomainException('Container membership indices start at rdf:_1 (§5.1.5).');
        }

        return self::rdf . '_' . $n;
    }
}
