<?php

/* testNamespaceDeclaration */
namespace Package;

/* testNamespaceDeclarationWithLevels */
namespace Vendor\SubLevel\Domain;

/* testNamespaceDeclarationWithReservedKeywords */
namespace For\Include\Fn;

/* testUseStatement */
use ClassName;

/* testUseStatementWithLevels */
use Vendor\Level\Domain;

/* testFunctionUseStatement */
use function function_name;

/* testFunctionUseStatementWithLevels */
use function Vendor\Level\function_in_ns;

/* testConstantUseStatement */
use const CONSTANT_NAME;

/* testConstantUseStatementWithLevels */
use const Vendor\Level\OTHER_CONSTANT;

/* testMultiUseUnqualified */
use UnqualifiedClassName,
    /* testMultiUsePartiallyQualified */
    Sublevel\PartiallyClassName;

/* testGroupUseStatement */
use Vendor\Level\{
    AnotherDomain,
    function function_grouped,
    const CONSTANT_GROUPED,
    Sub\YetAnotherDomain,
    function SubLevelA\function_grouped_too,
    const SubLevelB\CONSTANT_GROUPED_TOO,
};

/* testClassName */
class MyClass
    /* testExtendedFQN */
    extends \Vendor\Level\FQN
    /* testImplementsRelative */
    implements namespace\Name,
        /* testImplementsFQN */
        \Fully\Qualified,
        /* testImplementsUnqualified */
        Unqualified,
        /* testImplementsPartiallyQualifiedWithReservedKeyword */
        Exit\Level\Name
{
    /* testFunctionName */
    public function function_name(
        /* testTypeDeclarationRelative */
        ?namespace\Name|object $paramA,

        /* testTypeDeclarationFQN */
        \Fully\Qualified\Name $paramB,

        /* testTypeDeclarationUnqualified */
        Unqualified|false $paramC,

        /* testTypeDeclarationPartiallyQualified */
        ?Sublevel\Name $paramD,

    /* testReturnTypeFQN */
    ) : ?\Name {

        try {
            /* testFunctionCallRelative */
            echo NameSpace\function_name();

            /* testFunctionCallFQNWithReservedKeyword */
            echo \Vendor\Foreach\function_name();

            /* testFunctionCallUnqualified */
            echo function_name();

            /* testFunctionCallPartiallyQualified */
            echo Level\function_name();

        /* testCatchRelative */
        } catch (namespace\SubLevel\Exception $e) {

        /* testCatchFQN */
        } catch (\Exception $e) {

        /* testCatchUnqualified */
        } catch (Exception $e) {

        /* testCatchPartiallyQualified */
        } catch (Level\Exception $e) {
        }

        /* testNewRelative */
        $obj = new namespace\ClassName();

        /* testNewFQN */
        $obj = new \Vendor\ClassName();

        /* testNewUnqualified */
        $obj = new ClassName;

        /* testNewPartiallyQualified */
        $obj = new Level\ClassName;

        /* testDoubleColonRelative */
        $value = namespace\ClassName::property;

        /* testDoubleColonFQN */
        $value = \ClassName::static_function();

        /* testDoubleColonUnqualified */
        $value = ClassName::CONSTANT_NAME;

        /* testDoubleColonPartiallyQualified */
        $value = Level\ClassName::CONSTANT_NAME['key'];

        /* testInstanceOfRelative */
        $is = $obj instanceof namespace\ClassName;

        /* testInstanceOfFQN */
        if ($obj instanceof \Full\ClassName) {}

        /* testInstanceOfUnqualified */
        if ($a === $b && $obj instanceof ClassName && true) {}

        /* testInstanceOfPartiallyQualified */
        $is = $obj instanceof Partially\ClassName;
    }
}

function testHandlingExitDieTrueFalseNull() {
    /* testExitInNamespacedNameStart */
    echo Exit\Name;
    /* testExitInNamespacedNameMiddle */
    echo \Not\exit\Name;
    /* testExitInNamespacedNameEnd */
    echo \Not\Exit;
    /* testFullyQualifiedExitFunctionCall */
    \Exit();
    /* testFullyQualifiedExitConstant */
    // This is a parse error in PHP, but that's not our concern
    \exit;

    /* testDieInNamespacedNameStart */
    echo \Die\Name;
    /* testDieInNamespacedNameMiddle */
    echo \Not\die\Name;
    /* testDieInNamespacedNameEnd */
    echo \Not\DIE;
    /* testFullyQualifiedDieFunctionCall */
    \die();
    /* testFullyQualifiedDieConstant */
    // This is a parse error in PHP, but that's not our concern
    \DIE;

    /* testFalseInNamespacedNameStart */
    echo False\Name;
    /* testFalseInNamespacedNameMiddle */
    echo \Not\false\Name;
    /* testFalseInNamespacedNameEnd */
    echo \Not\FALSE;
    /* testFullyQualifiedFalse */
    echo \false;

    /* testTrueInNamespacedNameStart */
    echo \True\Name;
    /* testTrueInNamespacedNameMiddle */
    echo \Not\true\Name;
    /* testTrueInNamespacedNameEnd */
    echo \Not\True;
    /* testFullyQualifiedTrue */
    echo \TRUE;

    /* testNullInNamespacedNameStart */
    echo Null\Name;
    /* testNullInNamespacedNameMiddle */
    echo \Not\Null\Name;
    /* testNullInNamespacedNameEnd */
    echo \Not\null;
    /* testFullyQualifiedNull */
    echo \Null;
}

class NameAtStartOfAttribute {
    /* testUnqualifiedNameAtStart */
    #[Unqualified]
    public function unqualifiedA() {}

    /* testUnqualifiedNameAtStartWithParenthesis */
    #[Unqualified()]
    public function unqualifiedB() {}

    /* testPartiallyQualifiedNameAtStart */
    #[  Partially\Qualified  ]
    public function partiallyQualified() {}

    /* testFullyQualifiedNameAtStart */
    #[\Fully\Qualified()]
    public function fullyQualified() {}

    /* testNamespaceRelativeNameAtStart */
    #[namespace\Relative]
    public function namespaceRelative() {}
}

class NameInMiddleOfAttribute {
    #[
        UnqualifiedA,
        /* testUnqualifiedNameMiddle */
        UnqualifiedB,
        UnqualifiedC,
    ]
    public function ounqualifiedA() {}

    #[UnqualifiedA, /* testUnqualifiedNameMiddleWithParenthesis */ UnqualifiedB(), UnqualifiedC(),]
    public function unqualifiedB() {}

    #[Unqualified,
    /* testPartiallyQualifiedNameMiddle */ Partially\Qualified(),
    Unqualified(false)]
    public function partiallyQualified() {}

    #[Unqualified, /* testFullyQualifiedNameMiddle */ \Fully\Qualified, Unqualified(false)]
    public function fullyQualified() {}

    #[Unqualified, /* testNamespaceRelativeNameMiddle */ namespace\Relative, Unqualified(false)]
    public function namespaceRelative() {}
}

class NameAtEndOfAttribute {
    #[UnqualifiedA, /* testUnqualifiedNameAtEnd */ UnqualifiedB]
    public function ounqualifiedA() {}

    #[UnqualifiedA,
    /* testUnqualifiedNameAtEndWithParenthesis */ UnqualifiedB()]
    public function unqualifiedB() {}

    #[Unqualified,
    /* testPartiallyQualifiedNameAtEnd */
    Partially\Qualified]
    public function partiallyQualified() {}

    #[Unqualified, /* testFullyQualifiedNameAtEnd */ \Fully\Qualified,]
    public function fullyQualified() {}

    #[Unqualified, /* testNamespaceRelativeNameAtEnd */ namespace\Relative()]
    public function namespaceRelative() {}
}

/* testInvalidInPHP8Whitespace */
namespace \ Sublevel
          \ function_name();

/* testInvalidInPHP8Comments */
$value = \Fully
    // phpcs:ignore Stnd.Cat.Sniff -- for reasons
    \Qualified
    /* comment */
    \Name
    // comment
    :: function_name();

/* testInvalidDoubleBackslash */
// Intentional parse error.
$obj = new \\SomeClass();
