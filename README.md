How I Set up this file on arch linux

/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.4)"
//This installs PHP, Composer and Laravel

composer global require laravel/installer
//This installs Laravel - used it as the installation didn't seem to work properly

export PATH="$PATH:$HOME/.config/composer/vendor/bin"
//Used this to fix the path as only the root user was being able to acccess laravel and this helps setup the path for normal user

ls ~/.config/composer/vendor/bin
//After that I did a quick check to see that the path was configured properly

laravel new example-app
//Creating an example app

went through the configuration process selecting the options as necessary

pacman -S npm
//installed npm

npm install
//example-app was in vite and dependencies were missing in the installation 

php artisan migrate
//the migrations hadn't worked previously so initiated them manually

npm run dev
//launched the project
