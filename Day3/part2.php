<?php

$map = [];
// Get the input data and build a map
$input_data = fopen("./input.txt", "r");
while (($line = fgets($input_data)) !== false) {
  $map[] = str_split(trim($line));
}

$square_counter = 0;
$max_dimension = count($map[0])-1;
$td = $max_dimension;

// Loop all the possible square sizes, 
//  start at the largest (Maximum dimensions of map)
//  ending at 1x1
while($td > 0){  
    // For each dimension, loop the rows and columns to find a #
    foreach($map as $x=>$rows){
        foreach($rows as $y=>$columns){                            
            // Loop the width of the square, rotating by 1 each time
            for ($i = 0; $i < $td; $i++) {              
              // If we have a tree at this location check the square of $testing_dimension size
              // with this tree as the top left
              $topleft = @$map[$x+$i][$y]; // Add $i to X to move this to the right
              $topright = @$map[$x+$td][$y+$i]; // Add $i to the Y to move this down
              $bottomright= @$map[$x+$td-$i][$y+$td]; // Subtract $i from x to move this left
              $bottomleft = @$map[$x][$y+$td-$i]; // Subtract $i from y to move it up

              // The additions and subtractions of $i move serve to rotate the square

              // Now check if the 4 corners are trees
              if( $topleft === '#' &&
                  $topright === '#' &&
                  $bottomright === '#' &&
                  $bottomleft === '#'
              ){                
                // We have found a square, increase the counter
                $square_counter++;                 
              }
            }          
        }
    }
    // Reduce the checking square by 1 so we find the next size down
    $td--;
}

// echo out the solution
echo $square_counter."\n";