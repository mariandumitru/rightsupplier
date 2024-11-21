FROM nginx:latest

COPY docker/staging/nginx/default.conf /etc/nginx/conf.d/default.conf

COPY docker/staging/nginx/options-ssl-nginx.conf /etc/nginx/certs/options-ssl-nginx.conf

EXPOSE 80 443
