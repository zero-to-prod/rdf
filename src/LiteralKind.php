<?php

declare(strict_types=1);

namespace Zerotoprod\Rdf;

/**
 * The three kinds a literal takes, per §3.3 (its simple-literal sentence):
 *
 * - **LanguageTagged** — "A literal is a language-tagged string if the third
 *   element is present": its datatype IRI is exactly `rdf:langString` (§3.3).
 * - **Simple** — "simple literals consisting of only a lexical form without
 *   any datatype IRI or language tag" are "syntactic sugar for abstract
 *   syntax literals with the datatype IRI `xsd:string`" (§3.3, the
 *   simple-literal sentence — body prose, not a formal Note box).
 * - **Typed** — any other datatype IRI asserted (§3.3 second element).
 *
 * A unit enum because — unlike the rdf:type-driven `ClassKind`/`PropertyKind`
 * enums of the package family — none of these kinds is selected by a
 * vocabulary IRI: the discriminator is the (possibly absent) datatype IRI and
 * language tag themselves, so there is no IRI to back the cases with.
 *
 * @see https://www.w3.org/TR/rdf11-concepts/#section-Graph-Literal
 */
enum LiteralKind
{
    /** A language-tagged string: non-empty language tag, datatype IRI `rdf:langString` (§3.3). */
    case LanguageTagged;

    /** A simple literal: lexical form only — syntactic sugar for a literal with the datatype IRI `xsd:string` (§3.3, the simple-literal sentence). */
    case Simple;

    /** A literal with any other asserted datatype IRI (§3.3). */
    case Typed;
}
