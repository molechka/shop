
 if [ ! -d "/var/test_env/$1" ]; then 
                 echo "create folder for site $1"; 
                  mkdir /var/test_env/$1;   
             fi
    
             if [ -d "/var/test_env/$1/files/" && ! -L "/var/test_env/$1/files/" ]; then 
                    echo "replace files folder $1";
                     cp -Rf /var/test_env/$1/files/* ./new/files;     
              fi
    
   
    
               if [ -d "/var/test_env/$1/frame/config/" && ! -L "/var/test_env/$1/frame/config/" ]; then 
                  echo "replace config folder $1";
                   cp -Rf /var/test_env/$1/frame/config/* ./new/frame/config ;   
                 fi
    
                 if [ -f "/var/test_env/$1/config.php"  ]; then 
                       echo "replace config.php $1";
                         rm ./new/config.php;
                          cp  /var/test_env/$1/config.php ./new/config.php; 
                 fi