#!/bin/bash

# Prüfen, ob HOST_UID gesetzt ist
if [ ! -z "${HOST_UID}" ] && [ ! -z "${HOST_GID}" ] && [ ! -z "${HOST_USERNAME}" ] && [ ! -z "${HOST_GROUPNAME}" ]; then

  # Gruppe hinzufügen, wenn sie nicht existiert
  if ! getent group ${HOST_GROUPNAME} >/dev/null; then
    addgroup --gid ${HOST_GID} ${HOST_GROUPNAME}
  fi

  # Benutzer hinzufügen, wenn er nicht existiert
  if ! getent passwd ${HOST_USERNAME} >/dev/null; then
    useradd -u ${HOST_UID} -g ${HOST_GID} -d /home/${HOST_USERNAME} -m -s /bin/bash ${HOST_USERNAME}
  fi

  # Rechte für Documentroot Verzeichnis anpassen, falls nicht vom Host gemountet
  if ! mount | grep -q "/var/www/html "; then
    echo "/var/www/html is not mounted from the host."
    chown -R "${HOST_UID}:${HOST_GID}" /var/www/html
  else
    echo "/var/www/html is mounted from the host."
  fi

  # Apache Log Dir anpassen
  rm -rf /var/log/apache2/*
  chown -R ${HOST_UID}:${HOST_GID} /var/log/apache2
  chmod -R 755 /var/log/apache2

  # composer autoloader aktualisieren
  #su -s /bin/bash -c 'cd /var/www/html && composer dump-autoload --optimize' "${HOST_USERNAME}"

  # Apache als Benutzer mit der UID starten
  su -s /bin/bash -c 'exec apache2-foreground' ${HOST_USERNAME}
else
  # composer autoloader aktualisieren
  #su -s /bin/bash -c 'cd /var/www/html && composer dump-autoload --optimize' www-data

  exec apache2-foreground
fi
