## Developer Setup
1. [Install Docksal](https://docs.docksal.io/getting-started/setup/)
2. Run
    ```
    fin init
    fin start
    fin composer install
    ```
3. Go to browser and run : http://calvin-web.docksal.site/
4. Follow default Provus install process
5. Let the DB and other configurations be default
6. Click on 'Enable all Provus extensions' and ignore 'Install demo content'

## Commands
* Drush
   Use the command
    ```
    fin drush [command]
    ex: fin drush uli
    ex: fin drush cim
    ```

## Front-End Setup
1. Run
    ```
    fin build-theme provus_calvin`
    ```
