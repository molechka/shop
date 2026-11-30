
 if [[ -d "./old/files/" ]]; then 
      echo "replace files folder";
       cp -Rf ./old/files/* ./new/files;     
    fi
    
    if [[ -d "./old/frame/config/" ]]; then 
      echo "replace config folder";
       cp -Rf ./old/frame/config/* ./new/frame/config ;   
    fi
    
    if [[ -f "./old/config.php" ]]; then 
       echo "replace config.php";
       rm ./new/config.php;
       cp -Rf ./old/config.php ./new/config.php; 
    fi