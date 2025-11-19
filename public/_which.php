<?php
echo "_FILE: ".FILE_."\n";
echo "PWD: ".getcwd()."\n";
echo "PUBLIC PATH: ".realpath(_DIR_)."\n";
echo "APP ROOT: ".realpath(_DIR_.'/..')."\n";
