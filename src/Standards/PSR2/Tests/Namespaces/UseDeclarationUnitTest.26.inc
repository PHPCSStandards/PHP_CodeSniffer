<?php

// Intentional parse error (consecutive commas). The sniff bows out on parse errors, but it is not
// able to detect all of them. This test documents one which is not detected.
// This should be the only test in this file.
use Something /*comment*/ Something \\\\\{ Something, // comment
   Something Something \\\\ };
