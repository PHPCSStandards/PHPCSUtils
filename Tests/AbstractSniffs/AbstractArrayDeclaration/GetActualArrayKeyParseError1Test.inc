<?php

/*
 * Parse error. While it doesn't cause anything after this sample to tokenize incorrectly, let's keep it separate anyway.
 * 
 * The heredoc key for the first array item in $a is missing a closing curly. This causes the heredoc closer to not
 * be recognized by PHP itself (tokenized as T_STRING), which leads to the first and the second heredoc merging into
 * one heredoc when tokenized and swallowing everything in between.
 *
 * As this is a parse error, the fact that the result of the function will be incorrect (and undetermined) is not
 * our concern.
 * This test safeguards that the determination doesn't hang on an infinite loop while coming to that conclusion though.
 */

/* testParseErrorUnclosedBraceCreatesTokenizerIssue */
$a = [<<<EOT
hello ${name
EOT
 => 1, "k" => 2];
$b = [<<<EOT
x {$y
}
EOT
 => 1];
