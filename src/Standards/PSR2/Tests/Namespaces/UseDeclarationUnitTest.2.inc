<?php
namespace MyProject;

use  BarClass as Bar;
use \My\Full\Classname as Another, My\Full\NSname;
USE function My\Full\functionname as somefunction, My\Full\otherfunction;
Use const My\Full\constantname as someconstant, My\Full\otherconstant;

use BarClass as Bar,FooClass,BazClass as Baz;
use FUNCTION My\Full\functionname as somefunction,My\Full\otherfunction;
use /* comment */ const My\Full\constantname as someconstant,My\Full\otherconstant;
use
    function My\Full\functionname, My\Full\otherfunction;
use/* comment */Foo\Bar;
use/** comment */Foo\Baz;
use// comment
    Foo\Qux;
use

    Foo\Bar\Baz;


namespace AnotherProject;

use ArrayObject;


$foo = 'bar';

?>
