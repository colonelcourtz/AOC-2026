<?php

$map = [];
$start_time = microtime(true);
// Get the input data and build a map
$input_data = fopen("./input.txt", "r");
while (($line = fgets($input_data)) !== false) {
  $map[] = str_split(trim($line));
}

$square_counter = 0;
$max_dimension = count($map[0])-1;
$testing_dimension = $max_dimension;

// Loop all the possible square sizes, 
//  start at the largest (Maximum dimensions of map)
//  ending at 1x1
while($testing_dimension > 0){
    // For each dimension, loop the rows and columns to find a #
    foreach($map as $x=>$rows){
        foreach($rows as $y=>$columns){
            if($columns === '#'){
                // If we have a tree at this location check the square of $testing_dimension size
                // with this tree as the top left
                if( isset($map[$x+$testing_dimension][$y]) && $map[$x+$testing_dimension][$y] === '#'
                    && isset($map[$x][$y+$testing_dimension]) && $map[$x][$y+$testing_dimension] === '#'
                    && isset($map[$x+$testing_dimension][$y+$testing_dimension]) && $map[$x+$testing_dimension][$y+$testing_dimension] === '#'
                ){
                    // Optional visualization of each map with found square drawn
                   visualize($map, $x, $y, $testing_dimension);

                    // We have found a square, increase the counter
                    $square_counter++;
                }
            }
        }
    }
    // Reduce the checking square by 1 so we find the next size down
    $testing_dimension--;
}

// echo out the solution
echo $square_counter."\n";
echo microtime(true) - $start_time; exit;


// Optional visualizer to see the maps with found squares
function visualize($map, $x, $y, $testing_dimension) {

    // Draw the square's horizontal edges
    for($i = $y; $i <= $y + $testing_dimension; $i++) {
        $map[$x][$i] = '@';
        $map[$x + $testing_dimension][$i] = '@';
    }

    // Draw the square's vertical edges
    for($i = $x; $i <= $x + $testing_dimension; $i++) {
        $map[$i][$y] = '@';
        $map[$i][$y + $testing_dimension] = '@';
    }

    // Build the entire map into output then print the whole lot
    $output = "";

    foreach($map as $row) {
        foreach($row as $column) {
            if($column === '@') {
                $output .= "\033[1;92m@@\033[0m"; // if an @ symbol use ANSI escape codes to colour the values
            } else {
                $output .= $column . $column; // double the width to make it visually more square
            }
        }
        $output .= "\n";
    }

    // Display the frame
    echo $output;

    // small sleep so we can actually see the printed map
    //usleep(10000);
}