#!/usr/bin/env bash

# Deploy normally
function deploy_fully() {
  php artisan down

  update_code
  install_composer_packages
  optimize
  refresh_permissions
  migrate_database
  build_assets
  restart_queues
  # restart_pulse

  php artisan up
}

# Deploy fast
function deploy_fast() {
  php artisan down

  update_code
  # install_composer_packages
  optimize
  refresh_permissions
  # migrate_database
  # build_assets
  restart_queues
  # restart_pulse

  php artisan up
}

# Update code
function update_code() {
  git pull
  git submodule update --recursive # Update Essence
}

# Install composer packages
function install_composer_packages() {
  composer install --no-dev
}

# Optimize application
function optimize() {
  php artisan optimize
}

# Refresh file permissions
function refresh_permissions() {
  sudo chown -R www-data:www-data .
  sudo chmod -R ug=rw+X,o= .

  git checkout deploy.sh
  # git checkout deploy-worker.sh
}

# Migrate database
function migrate_database() {
  php artisan migrate:status # See the migration status first
  echo ~~~ I hope you made necessary update to .env! ~~~
  php artisan migrate # Migrate, should have confirmation on production
}

# Build assets
function build_assets() {
  npm ci
  npm run build
}

# Restart queues
function restart_queues() {
  # php artisan horizon:terminate
  php artisan queue:restart
}

# Restart Pulse
function restart_pulse() {
  php artisan pulse:restart
}

# Begin script

trap "echo; exit" INT

while getopts ":f" option; do
  case $option in
    f) # full
      deploy_fully
      exit;;
    *)
      exit;;
  esac
done

deploy_fast
