<?php

enum Foo
{
    /* testPureEnumCase */
    case SOME_CASE;
}

enum Boo: int {
    /* testBackingIntegerEnumCase */
    case ONE = 1;
}

enum Hoo: string
{
    /* testBackingStringEnumCase */
    case ONE = 'one';
}

enum ComplexEnum: int implements SomeInterface
{
    use SomeTrait {
        traitMethod as enumMethod;
    }

    const SOME_CONSTANT = true;

    /* testEnumCaseInComplexEnum */
    case ONE = 1;

    /* testEnumCaseIsCaseInsensitive */
    CaSe TWO = 2;

    public function someMethod(): bool
    {
        switch (true) {
            /* testCaseWithSemicolonIsNotEnumCase */
            case CONSTANT;
        }
    }

    /* testEnumCaseAfterSwitch */
    case THREE = 3;

    public function someOtherMethod(): bool
    {
        switch (true):
            /* testCaseInAlternativeSwitchInEnumIsNotEnumCase */
            case false:
        endswitch;
    }

    /* testEnumCaseAfterSwitchWithEndSwitch */
    case FOUR = 4;
}

switch (true) {
    /* testCaseWithConstantIsNotEnumCase */
    case CONSTANT:
    /* testCaseWithConstantAndIdenticalIsNotEnumCase */
    case CONSTANT === 1:
    /* testCaseWithAssignmentToConstantIsNotEnumCase */
    case CONSTANT = 1:
    /* testIsNotEnumCaseIsCaseInsensitive */
    cAsE CONSTANT:
/* testCaseConstantCloserMarker */
}

switch ($s):
    /* testCaseInAlternativeSwitchIsNotEnumCase */
    case CONSTANT:
        enum Foo {
            /* testEnumCaseNestedInAltSyntaxSwitch1 */
            case NAME;
        }
        /* testCaseInAlternativeSwitchIsNotEnumCaseCloserMarker */
        break;
    /* testCaseInAlternativeSwitchWithSemicolonIsNotEnumCase */
    case 'b';
        enum Bar:int {
            /* testEnumCaseNestedInAltSyntaxSwitch2 */
            case NAME = 1;
        }
        /* testCaseInAlternativeSwitchWithSemicolonIsNotEnumCaseCloserMarker */
        return;
endswitch;

switch ($x) {
    /* testCaseInSwitchWhenCreatingEnumInSwitch1 */
    case 'a': {
        enum Foo {
            /* testEnumCaseNestedInSwitch1 */
            case NAME;
        }
        break;
    /* testCaseInSwitchWhenCreatingEnumInSwitch1CloserMarker */
    }

    /* testCaseInSwitchWhenCreatingEnumInSwitch2 */
    case 'b';
        enum Bar: int {
            /* testEnumCaseNestedInSwitch2 */
            case NAME = 1;
        }
        /* testCaseInSwitchWhenCreatingEnumInSwitch2CloserMarker */
        break;
}

enum Foo: string {
    /* testKeywordAsEnumCaseNameShouldBeString1 */
    case INTERFACE = 'interface';
    /* testKeywordAsEnumCaseNameShouldBeString2 */
    case TRAIT = 'trait';
    /* testKeywordAsEnumCaseNameShouldBeString3 */
    case ENUM = 'enum';
    /* testKeywordAsEnumCaseNameShouldBeString4 */
    case FUNCTION = 'function';
    /* testKeywordAsEnumCaseNameShouldBeString5 */
    case FALSE = 'false';
    /* testKeywordAsEnumCaseNameShouldBeString6 */
    case DEFAULT = 'default';
    /* testKeywordAsEnumCaseNameShouldBeString7 */
    case ARRAY = 'array';
    /* testKeywordAsEnumCaseNameShouldBeString8 */
    case EXIT = 'exit';
}

// Related to https://github.com/PHPCSStandards/PHP_CodeSniffer/pull/1532#issuecomment-7073446480
enum NodeKind: string
{
    /* testEnumCaseNamedSwitch */
    case Switch = 'Switch';
    /* testNameAfterKeywordEnumCaseNameShouldBeString1 */
    case SwitchBody = 'SwitchBody';
    /* testNameAfterKeywordEnumCaseNameShouldBeString2 */
    case SwitchBraceDelimitedBody = 'SwitchBraceDelimitedBody';
    /* testEnumCaseNamedDeclare */
    case Declare = 'Declare';
}

enum Issue1562: string {
    public function switch($a) {
        return $a;
    }

    /* testEnumCaseAfterSwitchAsMethodName1 */
    case Bar = 'bar';
    /* testEnumCaseAfterSwitchAsMethodName2 */
    case Baz = 'baz';
}

enum Enum {
    /* testEnumCaseInEnumWithLegalKeywordNameEnum */
    case FOO;
}

enum if {
    /* testEnumCaseInEnumWithIllegalKeywordNameIf */
    case FOO;
}

enum clone {
    /* testEnumCaseInEnumWithIllegalKeywordNameClone */
    case FOO;
}

enum true: string {
    /* testEnumCaseInEnumWithIllegalKeywordNameTrue */
    case FOO = 'foo';
}

// Test for https://github.com/squizlabs/PHP_CodeSniffer/issues/497
switch ($value):
    /* testSwitchCaseScopeCloserSharedWithSwitch */
    case 1:
        echo 'one';
endswitch;

// Test for https://github.com/squizlabs/PHP_CodeSniffer/issues/879
switch ($type) {
    /* testSwitchCaseNestedIfWithAndWithoutBraces */
    case 1:
        if ($foo) {
            return true;
        } elseif ($baz)
            return true;
        else {
            echo 'else';
        }
        break;
}

// Test for https://github.com/squizlabs/PHP_CodeSniffer/issues/1590
switch ($num) {
    /* testSwitchCaseNestedInlineIfWithMoreThanThreeLines */
    case 0:
        if (1 > $num)
            return bar(
                baz(
                    "foobarbaz"
                )
            );
        break;
}

// Case and default bodies can also be started with a PHP close tag, which has an implied semicolon.
switch ($foo):
    /* testSwitchCaseStartsWithColon */
    case "foo":
        echo '<div>Some html</div>';
        break;
    /* testSwitchCaseStartsWithSemicolon */
    case "bar";
        echo '<div>Some html</div>';
        return;
    /* testSwitchCaseStartsWithPHPCloseTag */
    case "baz" ?>
        <div>Some html</div>
        <?php goto FOO;
endswitch;
