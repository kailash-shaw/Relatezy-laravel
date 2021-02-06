
git add *
git add -u


echo Please, commit your task?
read varname

git commit -m "  $varname   "

git pull origin master
