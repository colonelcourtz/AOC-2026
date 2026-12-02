<?php

// Define the waypoints array to loop around
$waypoints = ['r','o','y','g','b','v'];

$pointer = 1;
$total_counter = 0;

// Get the input data
$input_data = fopen("./input.txt", "r");
while (($line = fgets($input_data)) !== false) {
    // Loop each character in line loop and treat as an instruction
    foreach(str_split($line, 1) as $instruction){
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
}

echo $total_counter."\n";
exit;