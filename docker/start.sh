#!/bin/sh
set -e

# mod_php hanya bisa berjalan dengan satu MPM, yaitu prefork
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
a2enmod -q mpm_prefork

# Railway menentukan port lewat variabel PORT
echo "Listen ${PORT:=8080}" > /etc/apache2/ports.conf
export PORT

exec apache2-foreground
