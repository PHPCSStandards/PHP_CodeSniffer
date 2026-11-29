<?php

/*
 * Null ooalesce equal operator.
 */

/* testNullCoalesceOperator */
$bar = $bar ?? '';

/* testNullCoalesceEqualOperator */
$bar ??= '';

/* testParseErrorWhitespaceNotAllowed */
$bar ??  = '';

/* testParseErrorCommentNotAllowed */
$bar ??/*comment*/= '';

/* testLiveCoding */
// Intentional parse error. This has to be the last test in the file.
$bar ??
