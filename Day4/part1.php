<?php


// Get the input data and build a map
$input_data = fopen("./input.txt", "r");
$counter = [];
while (($line = fgets($input_data)) !== false) {   
    $line = str_replace(["\r","\n"], '', $line);
    //echo "-----------------------\n";
    //echo "Checking line $line\n";
   for($i = 1; $i<=8; $i++){        
        // Chunk the string into chunks of $i length // e.g first iteration is length 1, second iteration is length 2
        $chunks = array_chunk(str_split($line), $i);        
        $values=[];
        
        //print_r($chunks);

        foreach($chunks as $chunk){
            foreach($chunk as $n=>$value){
                $values[$n][] = $value;
            }
        }         
        $succeed = true;
        
        foreach($values as $valuegroup){
            $valueString = implode($valuegroup);
            $valueStringMinusQs = preg_replace('/\?/', '', $valueString);// Remove all ?s    
            
            if (!preg_match('/^(.)\1*$/u', $valueStringMinusQs) && strlen($valueStringMinusQs)>0) {
                //echo "failed match, we cannot repeat at $i, check next length\n";
                $succeed = false;
                break;                
            }
        }
        
        if($succeed === false){
            continue;
        }
        echo "Line $line with a count of $i\n";
        $counter[] = $i;
        break;
        
   }   
}

print_r($counter);
echo array_sum($counter)."\n";
exit;






// $available_colours = ['r','o','y','g','b','v'];

// Barcodes are 8 long
// red (r), orange (o), yellow (y), green (g), blue (b), and violet (v).

/*
function checkForPattern($string){
   $matches = [];    
    if(preg_match(
        '/(\w+)\1+/',
        $string,
        $matches    
    )){       
        // We have a repeating pattern already
        $counter[] = strlen($matches[1]);
        return strlen($matches[1]);                
    } 
}*/


 /*
    // Check if the string only contains 1 letter
    if (preg_match('/^(.)\1*$/u', $line)) {
        echo "this string has only 1 character in it: ".$line."\n";
        $counter[] = 1;
        continue;
    }    
    // Check if the string only contains 1 letter, after removing all ?s
    $testSingleChar = preg_replace('/\?/', '', $line);// Remove all ?s        
    if (preg_match('/^(.)\1*$/u', $testSingleChar)) {
        echo "this string has only 1 character in it: ".$line."\n";
        $counter[] = 1;
        continue;
    }

    // Check if we have a repeating pattern already
    if($patternCount = checkForPattern($line)){
        echo "This string already repeats, there are ".$patternCount." chars in the repeat ".$line."\n";
        $counter[] = $patternCount;
        continue;
    }
   
    
    echo "Now how about this one? ";


    // So we have 1 question mark, try relpacing the first question mark with each of the available colours
    // Loop these over and keep checking for repeat match
    
   // ?rv
   // ?b?y??r?

   // split into chunks of 1 then 2 then 3 then 4
*/