<?php

/* testValidGroupUse */
use Vendor\Package\{
    ClassA,
    Sub\ClassB as AliasB,
    function funcA,
    function Sub\funcB as aliasFuncB,
    const CONST_A,
    const Sub\CONST_B as ALIAS_CONST_B,
    // Comment inside use group.
    # Hash comment inside use group.
    // phpcs:ignore Standard.Category.Sniff
    /* Block comment */
    /** Docblock */
    const TRUE,
    const FALSE,
    const NULL,
    const SELF,
    const PARENT,
    Enum,
    Sub\Match as MyMatch,
    Default\Foo,
    Function\Bar,
    Const\Baz,
    function Function\qux,
    const Const\QUUX,
    Sub /* comment */ \ClassD,
    function Sub /* comment */ \funcD,
    function Sub\ /* comment */ Sub2\funcE,
    const Sub /* comment */ \ /* comment */ Sub2\CONST_E,
};

/* testValidGroupUseFunctionNoTrailingComma */
use Vendor\Package\{
    function funcNoTrail
};

/* testValidGroupUseConstNoTrailingComma */
use Vendor\Package\{
    const CONST_NO_TRAIL
};

/* testValidGroupUseWithFunctionModifier */
use function Vendor\Package\{
    funcModA,
    Sub\funcModB as aliasModB,
};

/* testValidGroupUseWithConstModifier */
use const Vendor\Package\{
    CONST_MOD_A,
    Sub\CONST_MOD_B as ALIAS_MOD_B,
};

/* testUnclosedFollowedByClass */
use Vendor\Package\{ClassA,

class Foo {
    public function bar() {}
}
;

/* testUnclosedFollowedBySemicolon */
use Vendor\Package\{ClassA;
function afterSemicolon() {}

/* testUnclosedFollowedByCloseTag */
use Vendor\Package\{ClassA,
?>
<?php
function afterCloseTag() {}

/* testUnclosedFollowedByFunctionNoComma */
use Vendor\Package\{ClassA

function afterNoComma() {}
;

/* testUnclosedFollowedByFunctionAfterComma */
use Vendor\Package\{ClassA,

function afterComma() {}
;

/* testUnclosedFollowedByFunctionByRefAfterComma */
use Vendor\Package\{ClassA,

function &afterCommaByRef() {}
;

/* testUnclosedFollowedByClosureAfterComma */
use Vendor\Package\{ClassA,

function () {};

/* testUnclosedFollowedByConstNoComma */
use Vendor\Package\{ClassA

const AFTER_NO_COMMA = 1;

/* testUnclosedFollowedByConstAfterComma */
use Vendor\Package\{ClassA,

const AFTER_COMMA = 1;

/* testUnclosedWithConstFollowedByFunctionWithReturn */
use Vendor\Package\{
    const INNER_CONST,

function afterUnclosedConst() {
    return;
}
;

/* testUnclosedFollowedByAttribute */
use Vendor\Package\{ClassA,

#[SomeAttribute]
function afterAttribute() {}
;

/* testUnclosedFollowedByEnum */
use Vendor\Package\{ClassA,

enum AfterUnclosedEnum {
    public function methodInEnum() {}
}
;

/* testUnclosedFollowedByValidGroupUse */
use Vendor\Package\{ClassA, ClassB

use Other\Package\{
    ClassC,
    function funcC,
};
