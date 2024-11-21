#!/usr/bin/env zsh

docker compose --env-file .env.local -f docker-compose.local.yml up -d
