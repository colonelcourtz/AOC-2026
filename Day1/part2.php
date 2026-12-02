<?php

$input_data = fopen("./input.txt", "r");
$boxes = [];
while (($line = fgets($input_data)) !== false) {        
    $boxes[] = (int)$line;
   
}

// Count the number of item types
$counts = array_count_values($boxes);

$indexer = [];

// Build array of items grouped by their count (there may be multiple with the same count)
foreach($counts as $item_code=>$count){
    $indexer[$count][] = $item_code;
}

// Sort by key so we have a list of counts ascending
ksort($indexer);

// Flatten the multidimensional array down to single values in order
$reducer = [];
foreach(array_reverse($indexer) as $group){
    foreach($group as $index){
        $reducer[] = $index;
    }
}

// Get first 3 items from array, these are the most common items
$most_common = array_splice($reducer, -3, 3); // Part 2 - simply take the last 3 instead of first 3 for the _least_ common

// Multiply all most common together
echo array_product($most_common)."\n";

// 54025476 is correct

exit;