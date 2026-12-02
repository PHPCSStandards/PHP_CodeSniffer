<?php

/*
 * Pipe operator.
 */

$result = "Hello World"
    /* testPipe1 */
    |> htmlentities(...)
    /* testPipe2 */|>str_split(...);

/* testParseErrorWhitespaceNotAllowed */
$result = "Hello World" | > htmlentities(...);

/* testParseErrorCommentNotAllowed */
$result = "Hello World" |/*comment*/ > htmlentities(...);

/* testLiveCoding */
// Intentional parse error. This has to be the last test in the file.
$result = "Hello World" |
