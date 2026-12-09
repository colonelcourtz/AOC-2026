<?php


const DEBUG = false;
// TESTS
/*
$num = 0;
$num = handleInstruction($num,"9");
$num = handleInstruction($num,"oct");
$num = handleInstruction($num,"bksp");
echo $num;
exit;
*/
// Get the input data and build a map
$input_data = fopen("./input.txt", "r");
$instructions = [];
while (($line = fgets($input_data)) !== false) {   
    $instructions = explode(" ", $line);
}

// Remove the [] from each instructions
foreach($instructions as $i=> $instruction){
    $instructions[$i] = trim(preg_replace(
        '/[\[\]]*/',
        " ",
        $instruction
    ));
}


$numbers = [];
foreach($instructions as $instruction1){    
    
    $currentValue = 0;
    $currentValue = handleInstruction($currentValue, $instruction1);    
    $numbers[] = $currentValue;

}

foreach($instructions as $instruction1){    
    foreach($instructions as $instruction2){        
            $currentValue = 0;
            $currentValue = handleInstruction($currentValue, $instruction1);
            $currentValue = handleInstruction($currentValue, $instruction2);            
            $numbers[] = $currentValue;        
    }    
}

foreach($instructions as $instruction1){    
    foreach($instructions as $instruction2){
        foreach($instructions as $instruction3){
            $currentValue = 0;
            $currentValue = handleInstruction($currentValue, $instruction1);
            $currentValue = handleInstruction($currentValue, $instruction2);
            $currentValue = handleInstruction($currentValue, $instruction3);
            $numbers[] = $currentValue;
        }
    }    
}
    


function handleInstruction($currentValue, $instruction){
    
    if(is_numeric($instruction)){
        if($currentValue == 0){
            if(DEBUG === true){
                echo "Would be appending $instruction to $currentValue but value is 0 so return $instruction\n";
            }
            return $instruction;
        }
        if(DEBUG === true){
            echo "Appending $instruction to $currentValue\n";
        }
        return $currentValue.$instruction;
    }
    
    if(str_contains($instruction,'*')){
        $value = substr($instruction, -1, 1);
        if(DEBUG === true){
            echo "Multiplying $currentValue value by $value\n";
        }
        return (int)$currentValue*(int)$value;
    }

    if(str_contains($instruction,'/')){     
        $value = substr($instruction, -1, 1);   
        if(DEBUG === true){
            echo "Dividing $currentValue value by $value\n";
        }
        return floor((int)$currentValue/(int)$value);
    }

    if(str_contains($instruction,'>')){

        // DO we handle -> on 0?
        
        $first = substr($instruction, 0, 1);
        $second = substr($instruction, -1, 1);
        if(DEBUG === true){
            echo "substituting $first with $second in $currentValue\n";
        }
        return str_replace(
            $first,
            $second,
            $currentValue,
        );
    }

    if($instruction === 'o c t'){
        if(DEBUG === true){
            echo "Converting $currentValue to octal representation\n";
        }    
        return decoct((int)$currentValue);
    }

    if($instruction === 'b k s p'){
        if(DEBUG === true){
            echo "Removing last character of $currentValue\n";
            echo "this makes ".substr($currentValue, 0, -1)."\n";
        }
        $returnValue= substr($currentValue, 0, -1);
        return $returnValue;
    }
}


$unique_numbers = array_unique($numbers);
asort($unique_numbers);

echo (array_sum(array_filter($unique_numbers)))."\n";

exit;

// Attempt 1 --  That's not the right answer; your answer is too low  :( -- Currently handling 3, where should be 1 2 or 3
// Attempt 2 -- That's it - was returning 0 if  0->?