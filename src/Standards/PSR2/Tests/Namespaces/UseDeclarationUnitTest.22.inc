<?php

// Intentional parse error (missing namespace separator before the opening curly brace).
// This should be the only test in this file.
use Vendor\Package { ClassA, ClassB };
