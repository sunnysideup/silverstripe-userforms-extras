#!/bin/bash

source ~/.nvm/nvm.sh
nvm use node

echo '------------------------------'
echo ' run build'
echo '------------------------------'
vendor/bin/webpack install vendor/sunnysideup/userforms-extras/client
vendor/bin/webpack build vendor/sunnysideup/userforms-extras/client --no-jquery
echo '------------------------------'
