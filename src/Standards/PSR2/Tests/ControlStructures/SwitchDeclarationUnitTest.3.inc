<?php

// Intentional parse error (missing colon after a case statement in the nested switch).
// This should be the only test in this file.
// Testing that the sniff still reports the fall-through comment error.

switch ($a) {
    case 1:
        echo 'x';
        switch ($b) {
            case 1
        }
    case 2:
        break;
}
