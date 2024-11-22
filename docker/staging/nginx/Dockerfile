FROM nginx:latest

RUN rm /etc/nginx/conf.d/default.conf

COPY docker/staging/nginx/staging.conf /etc/nginx/conf.d/staging.conf

COPY docker/staging/nginx/options-ssl-nginx.conf /etc/nginx/certs/options-ssl-nginx.conf

EXPOSE 80 443
