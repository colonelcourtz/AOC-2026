<?php

$cycle = ['r','o','y','g','b','v'];
$input_data = fopen("./input.txt", "r");

// Rearrange the items into the longest possible order
$rearranged = [];
while (($line = fgets($input_data)) !== false) {
    $instructions = str_split($line, 1);
    // Loop all instructions and put all Rs into new array and remove from original
    // Then when all Rs exhausted, move onto the next furthest from R which is V
    // Then continue with G, Y and O
    // Basicallt reverse order apart from the R we start on
    while(count($instructions) > 0){
        $r_index = array_search('r', $instructions);
        $v_index = array_search('v', $instructions);
        $b_index = array_search('b', $instructions);
        $g_index = array_search('g', $instructions);
        $y_index = array_search('y', $instructions);
        $o_index = array_search('o', $instructions);
        
        if($r_index || $r_index === 0){
            $rearranged[] = $instructions[$r_index];
            unset($instructions[$r_index]);
        }elseif($v_index || $v_index === 0){
            $rearranged[] = $instructions[$v_index];
            unset($instructions[$v_index]);
        }elseif($b_index || $b_index === 0){
            $rearranged[] = $instructions[$b_index];
            unset($instructions[$b_index]);
        }elseif($g_index || $g_index === 0){
            $rearranged[] = $instructions[$g_index];
            unset($instructions[$g_index]);
        }elseif($y_index || $y_index === 0){
            $rearranged[] = $instructions[$y_index];
            unset($instructions[$y_index]);
        }elseif($o_index || $o_index === 0){
            $rearranged[] = $instructions[$o_index];
            unset($instructions[$o_index]);
        }
    }    
}
// We now have the values rearranged into the longest possible journey

// Pass back into the part1 distance counter
$waypoints = ['r','o','y','g','b','v'];
$pointer = 1;
$total_counter = 0;

// Foreach character in line loop and treat as an instruction
foreach($rearranged as $instruction){
    $found = false;
    // Loop through the waypoints until we find the instruction
    // For each movement through the waypoints we add one to the total counter
    while(!$found){
        $total_counter++; 
        if($waypoints[$pointer] == $instruction){
            $found = true;
        }
        $pointer++;
        // Loop back to start of the waypoints array so we cycle 
        // through infinitely until found
        if($pointer > 5){
            $pointer = 0;
        }
    }
}

echo $total_counter."\n";
exit;